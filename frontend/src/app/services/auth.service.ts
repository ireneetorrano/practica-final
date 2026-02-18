import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { BehaviorSubject, tap } from 'rxjs';
import { environment } from '../../environments/environment';

export interface AuthUser {
  id: number;
  username: string;
}

@Injectable({
  providedIn: 'root'
})
export class AuthService {
  private http = inject(HttpClient);
  private apiUrl = environment.apiBaseUrl + '/auth';

  private usuario: AuthUser | null = null;
  private usuarioSubject = new BehaviorSubject<AuthUser | null>(null);

  currentUser$ = this.usuarioSubject.asObservable();

  constructor() {
    this.checkSession().subscribe();
  }

  get currentUser(): AuthUser | null {
    return this.usuario;
  }

  isAuthenticated(): boolean {
    return this.usuario !== null;
  }

  register(username: string, password: string) {
    return this.http.post<any>(
      this.apiUrl + '/register.php',
      { username: username, password: password },
      { withCredentials: true }
    );
  }

  login(username: string, password: string) {
    return this.http.post<any>(
      this.apiUrl + '/login.php',
      { username: username, password: password },
      { withCredentials: true }
    ).pipe(
      tap((resp: any) => {
        const data = resp?.data;
        if (resp?.success && data?.id && data?.username) {
          this.setUser({
            id: Number(data.id),
            username: String(data.username)
          });
        }
      })
    );
  }

  checkSession() {
    return this.http.get<any>(this.apiUrl + '/check-session.php', { withCredentials: true }).pipe(
      tap((resp: any) => {
        const data = resp?.data;
        if (resp?.success && data?.authenticated && data?.id && data?.username) {
          this.setUser({
            id: Number(data.id),
            username: String(data.username)
          });
        } else {
          this.setUser(null);
        }
      })
    );
  }

  logout() {
    return this.http.post<any>(this.apiUrl + '/logout.php', {}, { withCredentials: true }).pipe(
      tap(() => {
        this.setUser(null);
      })
    );
  }

  private setUser(user: AuthUser | null): void {
    this.usuario = user;
    this.usuarioSubject.next(user);
  }
}
