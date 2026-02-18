import { Component, inject, OnInit } from '@angular/core';
import { UserActionsService } from '../../services/user-actions.service';
import { CountryCardComponent } from '../../components/country-card/country-card.component';

@Component({
    selector: 'app-visited',
    standalone: true,
    imports: [ CountryCardComponent],
    templateUrl: './visited.component.html'
})
export class VisitedComponent implements OnInit {
    visited: any[] = [];
    private userActionsService = inject(UserActionsService);

    ngOnInit() {
        this.userActionsService.getVisited().subscribe(data => {
            this.visited = data;
        });
    }

    removeCountry(country: any) {
        this.visited = this.visited.filter(c => c.id !== country.id);
    }
}
