import { Component, OnInit, inject } from '@angular/core';
import { PlacesService } from '../../services/places.service';
import { ContinentCardComponent } from '../../components/continent-card/continent-card.component';

@Component({
    selector: 'app-home',
    standalone: true,
    imports: [ContinentCardComponent],
    templateUrl: './home.component.html',
})
export class HomeComponent implements OnInit {
    continentes: any[] = [];
    errorMessage = '';

    private placesService = inject(PlacesService);

    ngOnInit() {
        this.placesService.getContinentes().subscribe({
            next: (continentes) => {
                this.continentes = continentes;
                this.errorMessage = '';
                console.log('Continentes cargados:', continentes.length);
            },
            error: (err) => {
                console.error('Error cargando continentes:', err);
                this.errorMessage = 'No se pudieron cargar los continentes.';
                this.continentes = [];
            }
        });
    }
}
