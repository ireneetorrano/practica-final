import { Component, Input } from '@angular/core';
import { RouterLink } from '@angular/router';
import { Continent } from '../../services/places.service';

@Component({
    selector: 'app-continent-card',
    standalone: true,
    imports: [RouterLink],
    templateUrl: './continent-card.component.html'
})
export class ContinentCardComponent {
    @Input({ required: true }) continent!: Continent;
}
