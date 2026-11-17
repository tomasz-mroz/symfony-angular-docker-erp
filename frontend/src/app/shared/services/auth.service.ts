import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Router } from '@angular/router';
import { Observable, ReplaySubject, tap, take } from 'rxjs';
import { DOCUMENT } from '@angular/common';

export interface UserProfile {
  id: number | string;
  email: string;
  roles: string[];
  permissions: Record<string, string>;
  config?: any;
}

export interface UserPermissions {
  [module: string]: {
    read: boolean;
    write: boolean;
    full: boolean;
    admin_root: boolean;
  };
}

@Injectable({
  providedIn: 'root',
})
export class AuthService {
  private http = inject(HttpClient);
  private router = inject(Router);
  private document = inject(DOCUMENT);
  private tokenKey = 'jwt_token';

  private readonly profileSubject = new ReplaySubject<UserProfile>(1);
  private readonly permissionSubject = new ReplaySubject<UserPermissions>(1);

  constructor() {
    this.permissionSubject.next({
      magazyn: { read: false, write: false, full: false, admin_root: false },
      produkcja: { read: false, write: false, full: false, admin_root: false },
      kadry: { read: false, write: false, full: false, admin_root: false },
      system: { read: false, write: false, full: false, admin_root: false },
      zlecenia: { read: false, write: false, full: false, admin_root: false },
      produkty: { read: false, write: false, full: false, admin_root: false },
      pracownicy: { read: false, write: false, full: false, admin_root: false },
    });

    if (this.isLoggedIn()) {
      this.loadProfile();
    }
  }

  public login(credentials: { email: string; password: string }): Observable<{ token: string }> {
    return this.http.post<{ token: string }>('/api/login', credentials).pipe(
      tap((response) => {
        localStorage.setItem(this.tokenKey, response.token);
        this.loadProfile();
      }),
    );
  }

  public loadProfile(): void {
    this.http
      .get<UserProfile>('/api/permissions')
      .pipe(take(1))
      .subscribe({
        next: (response) => {
          this.profileSubject.next(response);
          this.calculatePermissions(response);

          if (this.document.body) {
            this.document.body.classList.add('asf-splash-screen-hidden');
          }
        },
        error: (err) => {
          console.error('Nie udało się pobrać profilu', err);
          if (err.status === 401) {
            this.logout();
          }
        },
      });
  }

  public getProfile(): Observable<UserProfile> {
    return this.profileSubject.asObservable();
  }

  public getUserPermissions(): Observable<UserPermissions> {
    return this.permissionSubject.asObservable();
  }

  public getToken(): string | null {
    return localStorage.getItem(this.tokenKey);
  }

  public logout(): void {
    localStorage.removeItem(this.tokenKey);
    this.router.navigate(['/login']);
  }

  public isLoggedIn(): boolean {
    const token = this.getToken();
    if (!token) {
      return false;
    }

    try {
      const payload = JSON.parse(atob(token.split('.')[1]));
      const isExpired = Math.floor(Date.now() / 1000) >= payload.exp;

      if (isExpired) {
        this.logout();
        return false;
      }
      return true;
    } catch {
      this.logout();
      return false;
    }
  }

  private calculatePermissions(profile: UserProfile): void {
    const rawPermissions = profile.permissions || {};
    const calculated: UserPermissions = {};

    const modules = [
      'magazyn',
      'produkcja',
      'kadry',
      'system',
      'zlecenia',
      'produkty',
      'pracownicy',
    ];

    modules.forEach((module) => {
      const level = rawPermissions[module] || 'none';

      calculated[module] = {
        read: ['read', 'write', 'full', 'admin_root'].includes(level),
        write: ['write', 'full', 'admin_root'].includes(level),
        full: ['full', 'admin_root'].includes(level),
        admin_root: ['admin_root'].includes(level),
      };
    });

    this.permissionSubject.next(calculated);
  }

  public getCurrentUserId(): number | string | null {
    const token = this.getToken();
    if (!token) return null;

    try {
      const payload = JSON.parse(atob(token.split('.')[1]));
      return payload.id || payload.sub || payload.userId || null;
    } catch {
      return null;
    }
  }
}
