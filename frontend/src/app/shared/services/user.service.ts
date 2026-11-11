import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { User } from '../interface/user';

@Injectable({
  providedIn: 'root',
})
export class UserService {
  private readonly http = inject(HttpClient);

  // Pobranie pojedynczego użytkownika po ID (lub UUID)
  get(id: number | string): Observable<User> {
    return this.http.get<User>(`/api/users/${id}`);
  }

  // Pobranie listy użytkowników (jeśli potrzebne w tabeli)
  getList(): Observable<User[]> {
    return this.http.get<User[]>('/api/users');
  }

  // Usunięcie użytkownika
  delete(id: number | string): Observable<void> {
    return this.http.delete<void>(`/api/users/${id}`);
  }

  // Aktualizacja uprawnień użytkownika (używane w zakładce uprawnień)
  updatePermissions(id: number | string, permissions: Record<string, string>): Observable<any> {
    return this.http.put(`/api/permissions/user/${id}`, { permissions });
  }
}
