import { Component, inject, OnInit } from '@angular/core';
import { UserActionsService } from '../../services/user-actions.service';
import { CountryCardComponent } from '../../components/country-card/country-card.component';
import { Pais } from '../../services/places.service';

@Component({
    selector: 'app-wishlist',
    standalone: true,
    imports: [ CountryCardComponent],
    templateUrl: './wishlist.component.html'
})
export class WishlistComponent implements OnInit {
    wishlist: any[] = [];
    private userActionsService = inject(UserActionsService);

    ngOnInit() {
        this.userActionsService.getWishlist().subscribe(data => {
            this.wishlist = data;
        });
    }

    removeCountry(country: Pais) {
        this.wishlist = this.wishlist.filter(c => c.id !== country.id);
    }
}
