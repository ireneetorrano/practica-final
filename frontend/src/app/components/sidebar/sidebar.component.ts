import { Component, inject } from '@angular/core';
import { RouterLink, RouterLinkActive } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { PlacesService } from '../../services/places.service';
import { UserActionsService } from '../../services/user-actions.service';
import { Login } from '../login/login';
import { AuthService } from '../../services/auth.service';

@Component({
    selector: 'app-sidebar',
    standalone: true,
    imports: [RouterLink, RouterLinkActive, FormsModule, Login],
    templateUrl: './sidebar.component.html'
})
export class SidebarComponent {
    searchTerm: string = '';
    searchResults: any[] = [];
    showSearch: boolean = false;
    mobileMenuOpen: boolean = false;
    showAuth: boolean = false;

    toastMessage: string = '';
    toastType: 'success' | 'error' = 'success';
    private toastTimer: any = null;

    private placesService = inject(PlacesService);
    private userActionsService = inject(UserActionsService);
    authService = inject(AuthService);

    constructor() {
        this.authService.currentUser$.subscribe(user => {
            if (user) {
                this.closeAuth();
            }
        });
    }

    toggleSearch() {
        this.showSearch = !this.showSearch;
        this.searchTerm = '';
        this.searchResults = [];
        if (this.showSearch) {
            this.userActionsService.loadCountryStatus().subscribe();
        }
    }

    toggleMobileMenu() {
        this.mobileMenuOpen = !this.mobileMenuOpen;
    }

    closeMobileMenu() {
        this.mobileMenuOpen = false;
    }

    toggleAuth() {
        this.mobileMenuOpen = false;
        this.showAuth = !this.showAuth;
    }

    closeAuth() {
        this.showAuth = false;
    }

    logout() {
        this.authService.logout().subscribe();
        this.closeAuth();
    }

    onSearch() {
        if (this.searchTerm.length > 2) {
            this.userActionsService.loadCountryStatus().subscribe(() => {
                this.placesService.searchPaises(this.searchTerm).subscribe(results => {
                    this.searchResults = results;
                });
            });
        } else {
            this.searchResults = [];
        }
    }

    addToWishlist(item: any) {
        this.userActionsService.addWishlist('country', this.getItemId(item)).subscribe({
            next: () => {
                this.showToast(`${item.name} anadido a paises deseados.`, 'success');
                this.closeMobileMenu();
            },
            error: (err) => {
                this.showToast(err?.error?.message || 'Debes iniciar sesion para guardar paises.', 'error');
            }
        });
    }

    addToVisited(item: any) {
        this.userActionsService.addVisited('country', this.getItemId(item)).subscribe({
            next: () => {
                this.showToast(`${item.name} marcado como visitado.`, 'success');
                this.closeMobileMenu();
            },
            error: (err) => {
                this.showToast(err?.error?.message || 'Debes iniciar sesion para guardar paises.', 'error');
            }
        });
    }

    isItemInWishlist(item: any): boolean {
        return this.userActionsService.isCountryInWishlist(this.getItemId(item));
    }

    isItemVisited(item: any): boolean {
        return this.userActionsService.isCountryVisited(this.getItemId(item));
    }

    closeToast() {
        this.toastMessage = '';
    }

    private showToast(message: string, type: 'success' | 'error') {
        this.toastMessage = message;
        this.toastType = type;

        if (this.toastTimer) {
            clearTimeout(this.toastTimer);
        }

        this.toastTimer = setTimeout(() => {
            this.toastMessage = '';
        }, 2500);
    }

    private getItemId(item: any): number {
        return Number(item?.id ?? item?.id_pais ?? item?.pais_id ?? 0);
    }
}
