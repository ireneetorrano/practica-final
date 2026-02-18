import { Routes } from '@angular/router';
import { HomeComponent } from './pages/home/home.component';
import { ContinentCountriesComponent } from './pages/continent-countries/continent-countries.component';
import { WishlistComponent } from './pages/wishlist/wishlist.component';
import { VisitedComponent } from './pages/visited/visited.component';

export const routes: Routes = [
    { path: '', component: HomeComponent },
    { path: 'continent/:id', component: ContinentCountriesComponent },
    { path: 'wishlist', component: WishlistComponent },
    { path: 'visited', component: VisitedComponent },
    { path: '**', redirectTo: '' }
];
