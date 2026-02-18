import { inject, Injectable } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Observable, finalize, forkJoin, map, of, shareReplay, tap, throwError } from 'rxjs';
import { AuthService } from './auth.service';
import { environment } from '../../environments/environment';

@Injectable({
  providedIn: 'root'
})
export class UserActionsService {
  private http = inject(HttpClient);
  private authService = inject(AuthService);
  private apiUrl = environment.apiBaseUrl + '/usuario-eleccion';

  private httpOptions = {
    headers: new HttpHeaders({
      'Content-Type': 'application/json'
    }),
    withCredentials: true
  };

  private wishlistIds = new Set<number>();
  private visitedIds = new Set<number>();
  private statusLoaded = false;
  private loadingStatus$: Observable<void> | null = null;

  constructor() {
    this.authService.currentUser$.subscribe((user) => {
      if (!user) {
        this.clearStatusCache();
      } else {
        this.statusLoaded = false;
      }
    });
  }

  private sinSesionError(): Observable<never> {
    return throwError(() => ({
      error: { message: 'Debes iniciar sesion para guardar paises.' }
    }));
  }

  private convertirPais(item: any) {
    let iso2 = '';
    if (item && item.iso2) {
      iso2 = String(item.iso2).toLowerCase();
    }

    let imagen = null;
    if (iso2 !== '') {
      imagen = 'https://flagcdn.com/w320/' + iso2 + '.png';
    }

    return {
      id: Number(item.id_pais || item.id),
      name: String(item.nombre_pais || item.name || ''),
      capital: String(item.capital || ''),
      population: Number(item.population || 0),
      image_url: imagen,
      iso2: iso2
    };
  }

  addWishlist(itemType: 'country' | 'city', itemId: number): Observable<any> {
    if (!this.authService.isAuthenticated()) {
      return this.sinSesionError();
    }

    return this.http.post(
      this.apiUrl + '/add-deseado.php',
      { pais_id: itemId },
      this.httpOptions
    ).pipe(
      tap(() => {
        this.wishlistIds.add(itemId);
        this.visitedIds.delete(itemId);
      })
    );
  }

  removeWishlist(itemType: 'country' | 'city', itemId: number): Observable<any> {
    if (!this.authService.isAuthenticated()) {
      return this.sinSesionError();
    }

    return this.http.request('delete', this.apiUrl + '/remove.php', {
      ...this.httpOptions,
      body: { pais_id: itemId }
    }).pipe(
      tap(() => {
        this.wishlistIds.delete(itemId);
        this.visitedIds.delete(itemId);
      })
    );
  }

  addVisited(itemType: 'country' | 'city', itemId: number): Observable<any> {
    if (!this.authService.isAuthenticated()) {
      return this.sinSesionError();
    }

    return this.http.post(
      this.apiUrl + '/mark-visitado.php',
      { pais_id: itemId },
      this.httpOptions
    ).pipe(
      tap(() => {
        this.visitedIds.add(itemId);
        this.wishlistIds.delete(itemId);
      })
    );
  }

  removeVisited(itemType: 'country' | 'city', itemId: number): Observable<any> {
    if (!this.authService.isAuthenticated()) {
      return this.sinSesionError();
    }

    return this.http.request('delete', this.apiUrl + '/remove.php', {
      ...this.httpOptions,
      body: { pais_id: itemId }
    }).pipe(
      tap(() => {
        this.visitedIds.delete(itemId);
        this.wishlistIds.delete(itemId);
      })
    );
  }

  getWishlist(): Observable<any[]> {
    if (!this.authService.isAuthenticated()) {
      return of([]);
    }

    return this.http.get<any>(this.apiUrl + '/get-deseados.php', this.httpOptions).pipe(
      map((resp: any) => {
        if (!resp || !resp.data || !Array.isArray(resp.data.paises_deseados)) {
          return [];
        }

        const lista: any[] = [];
        for (let i = 0; i < resp.data.paises_deseados.length; i++) {
          lista.push(this.convertirPais(resp.data.paises_deseados[i]));
        }
        return lista;
      })
    );
  }

  getVisited(): Observable<any[]> {
    if (!this.authService.isAuthenticated()) {
      return of([]);
    }

    return this.http.get<any>(this.apiUrl + '/get-visitados.php', this.httpOptions).pipe(
      map((resp: any) => {
        if (!resp || !resp.data || !Array.isArray(resp.data.paises_visitados)) {
          return [];
        }

        const lista: any[] = [];
        for (let i = 0; i < resp.data.paises_visitados.length; i++) {
          lista.push(this.convertirPais(resp.data.paises_visitados[i]));
        }
        return lista;
      })
    );
  }

  loadCountryStatus(): Observable<void> {
    if (!this.authService.isAuthenticated()) {
      this.clearStatusCache();
      return of(void 0);
    }

    if (this.statusLoaded) {
      return of(void 0);
    }

    if (this.loadingStatus$) {
      return this.loadingStatus$;
    }

    this.loadingStatus$ = forkJoin({
      wishlist: this.getWishlist(),
      visited: this.getVisited()
    }).pipe(
      tap(({ wishlist, visited }) => {
        this.wishlistIds = new Set<number>(wishlist.map(item => Number(item.id)));
        this.visitedIds = new Set<number>(visited.map(item => Number(item.id)));
        this.statusLoaded = true;
      }),
      map(() => void 0),
      finalize(() => {
        this.loadingStatus$ = null;
      }),
      shareReplay(1)
    );

    return this.loadingStatus$;
  }

  isCountryInWishlist(countryId: number): boolean {
    return this.wishlistIds.has(countryId);
  }

  isCountryVisited(countryId: number): boolean {
    return this.visitedIds.has(countryId);
  }

  private clearStatusCache(): void {
    this.wishlistIds.clear();
    this.visitedIds.clear();
    this.statusLoaded = false;
    this.loadingStatus$ = null;
  }
}
