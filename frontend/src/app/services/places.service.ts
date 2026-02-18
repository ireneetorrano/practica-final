import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { map, of } from 'rxjs';
import { environment } from '../../environments/environment';

export interface Continent {
  id: number;
  name: string;
  image_url: string;
}

export interface Pais {
  id: number;
  name: string;
  capital: string;
  population: number;
  image_url: string | null;
  iso2?: string;
}

@Injectable({
  providedIn: 'root'
})
export class PlacesService {
  private http = inject(HttpClient);
  private baseUrl = environment.apiBaseUrl;

  getContinentes() {
    return this.http.get<any>(this.baseUrl + '/continentes/get-all.php').pipe(
      map((response: any) => {
        const data = this.getData(response);
        const rows = Array.isArray(data) ? data : [];
        return this.normalizeContinents(rows);
      })
    );
  }

  getPaises() {
    return this.http.get<any>(this.baseUrl + '/paises/get-all.php').pipe(
      map((response: any) => {
        const data = this.getData(response);
        const rows = data && Array.isArray(data.paises) ? data.paises : [];
        return this.normalizeCountries(rows);
      })
    );
  }

  getPaisesByContinente(continenteId: number) {
    return this.http.get<any>(this.baseUrl + '/paises/get-by-continent.php?id=' + continenteId).pipe(
      map((response: any) => {
        const data = this.getData(response);
        const rows = data && Array.isArray(data.paises) ? data.paises : [];
        return this.normalizeCountries(rows);
      })
    );
  }

  searchPaises(nombrePais: string) {
    const q = nombrePais.trim();
    if (q.length < 2) {
      return of([]);
    }

    return this.http.get<any>(this.baseUrl + '/paises/search.php?q=' + encodeURIComponent(q)).pipe(
      map((response: any) => {
        const data = this.getData(response);
        const rows = data && Array.isArray(data.paises) ? data.paises : [];
        return this.normalizeCountries(rows);
      })
    );
  }

  getPaisDetails(paisId: number) {
    return this.http.get<any>(this.baseUrl + '/paises/get-details.php?id=' + paisId).pipe(
      map((response: any) => {
        const data = this.getData(response);
        return this.normalizeCountry(data);
      })
    );
  }

  addPaisDeseado(paisId: number) {
    return this.http.post(this.baseUrl + '/usuario-eleccion/add-deseado.php', { pais_id: paisId });
  }

  markPaisVisitado(paisId: number) {
    return this.http.post(this.baseUrl + '/usuario-eleccion/mark-visitado.php', { pais_id: paisId });
  }

  unmarkPaisVisitado(paisId: number) {
    return this.http.post(this.baseUrl + '/usuario-eleccion/unmark-visitado.php', { pais_id: paisId });
  }

  getPaisesDeseados() {
    return this.http.get(this.baseUrl + '/usuario-eleccion/get-deseados.php');
  }

  getPaisesVisitados() {
    return this.http.get(this.baseUrl + '/usuario-eleccion/get-visitados.php');
  }

  getAllPaisesUsuario() {
    return this.http.get(this.baseUrl + '/usuario-eleccion/get-all.php');
  }

  removePais(paisId: number) {
    return this.http.request('delete', this.baseUrl + '/usuario-eleccion/remove.php?id=' + paisId);
  }

  private getData(response: any): any {
    if (response && response.data !== undefined) {
      return response.data;
    }
    return response;
  }

  private normalizeContinents(rows: any[]): Continent[] {
    const continents: Continent[] = [];
    for (let i = 0; i < rows.length; i++) {
      const row = rows[i];
      const name = String(row?.name || '');
      const imageFromApi = String(row?.image_url || '').trim();
      continents.push({
        id: Number(row?.id || 0),
        name: name,
        image_url: imageFromApi !== '' ? imageFromApi : '/img/Europa.png'
      });
    }
    return continents;
  }

  private normalizeCountries(rows: any[]): Pais[] {
    const countries: Pais[] = [];
    for (let i = 0; i < rows.length; i++) {
      countries.push(this.normalizeCountry(rows[i]));
    }
    return countries;
  }

  private normalizeCountry(row: any): Pais {
    const iso2 = String(row?.iso2 || '').toLowerCase();
    const imageUrl = iso2 ? 'https://flagcdn.com/w320/' + iso2 + '.png' : null;

    return {
      id: Number(row?.id || row?.id_pais || 0),
      name: String(row?.name || row?.nombre_pais || ''),
      capital: String(row?.capital || ''),
      population: Number(row?.population || 0),
      iso2: iso2 || undefined,
      image_url: imageUrl
    };
  }
}
