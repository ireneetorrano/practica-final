import { Component, inject, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { PlacesService, Pais, Continent } from '../../services/places.service';
import { CountryCardComponent } from '../../components/country-card/country-card.component';
import { HttpClientModule } from '@angular/common/http';

@Component({
    selector: 'app-continent-countries',
    standalone: true,
    imports: [CommonModule, CountryCardComponent, HttpClientModule, RouterLink],
    templateUrl: './continent-countries.component.html'
})
export class ContinentCountriesComponent implements OnInit {
    countries: Pais[] = [];
    continentId!: number;
    continentName: string = '';

    private route = inject(ActivatedRoute);
    private placesService = inject(PlacesService);

    ngOnInit() {
        this.route.params.subscribe(params => {
            this.continentId = +params['id'];
            this.loadContinentName();

            this.placesService.getPaisesByContinente(this.continentId).subscribe(data => {
                this.countries = data;
            });
        });
    }

    private loadContinentName() {
        this.placesService.getContinentes().subscribe((continents: Continent[]) => {
            const current = continents.find(c => c.id === this.continentId);
            this.continentName = current?.name ?? `Continente ${this.continentId}`;
        });
    }
}
