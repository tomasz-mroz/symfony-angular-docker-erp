import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { User } from '../interface/user';

@Injectable({
  providedIn: 'root',
})
export class UserService {
  private readonly http = inject(HttpClient);

  get(id: number | string): Observable<User> {
    return this.http.get<User>(`/api/users/${id}`);
  }

  getList(): Observable<User[]> {
    return this.http.get<User[]>('/api/users');
  }

  delete(id: number | string): Observable<void> {
    return this.http.delete<void>(`/api/users/${id}`);
  }

  updatePermissions(id: number | string, permissions: Record<string, string>): Observable<any> {
    return this.http.put(`/api/permissions/user/${id}`, { permissions });
  }

  update(id: number | string, data: Partial<User>): Observable<User> {
    return this.http.put<User>(`/api/users/${id}`, data);
  }
}
