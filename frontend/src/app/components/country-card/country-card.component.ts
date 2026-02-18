import { Component, EventEmitter, Input, OnChanges, OnInit, Output, SimpleChanges, inject } from '@angular/core';
import { DecimalPipe } from '@angular/common';
import { Pais } from '../../services/places.service';
import { UserActionsService } from '../../services/user-actions.service';
import { AuthService } from '../../services/auth.service';

@Component({
  selector: 'app-country-card',
  standalone: true,
  imports: [DecimalPipe],
  templateUrl: './country-card.component.html'
})
export class CountryCardComponent implements OnInit, OnChanges {
  @Input({ required: true }) country!: Pais;
  @Input() listType: 'wishlist' | 'visited' | 'default' = 'default';
  @Output() onRemove = new EventEmitter<Pais>();

  isInWishlist = false;
  isVisited = false;

  private userActionsService = inject(UserActionsService);
  private authService = inject(AuthService);

  ngOnInit() {
    this.refreshStatus();
  }

  ngOnChanges(changes: SimpleChanges) {
    if (changes['country']) {
      this.refreshStatus();
    }
  }

  private refreshStatus() {
    if (!this.country || !this.authService.isAuthenticated()) {
      this.isInWishlist = false;
      this.isVisited = false;
      return;
    }

    this.userActionsService.loadCountryStatus().subscribe(() => {
      this.isInWishlist = this.userActionsService.isCountryInWishlist(this.country.id);
      this.isVisited = this.userActionsService.isCountryVisited(this.country.id);
    });
  }

  toggleWishlist() {
    const request = this.isInWishlist
      ? this.userActionsService.removeWishlist('country', this.country.id)
      : this.userActionsService.addWishlist('country', this.country.id);

    request.subscribe({
      next: () => {
        this.isInWishlist = this.userActionsService.isCountryInWishlist(this.country.id);
        this.isVisited = this.userActionsService.isCountryVisited(this.country.id);
        this.emitIfRemovedFromCurrentList();
      },
      error: (err) => {
        alert(err?.error?.message || 'Debes iniciar sesion para guardar paises.');
      }
    });
  }

  toggleVisited() {
    const request = this.isVisited
      ? this.userActionsService.removeVisited('country', this.country.id)
      : this.userActionsService.addVisited('country', this.country.id);

    request.subscribe({
      next: () => {
        this.isInWishlist = this.userActionsService.isCountryInWishlist(this.country.id);
        this.isVisited = this.userActionsService.isCountryVisited(this.country.id);
        this.emitIfRemovedFromCurrentList();
      },
      error: (err) => {
        alert(err?.error?.message || 'Debes iniciar sesion para guardar paises.');
      }
    });
  }

  private emitIfRemovedFromCurrentList() {
    if (this.listType === 'wishlist' && !this.isInWishlist) {
      this.onRemove.emit(this.country);
    }

    if (this.listType === 'visited' && !this.isVisited) {
      this.onRemove.emit(this.country);
    }
  }
}
