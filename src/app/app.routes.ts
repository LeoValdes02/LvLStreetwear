import { Routes } from '@angular/router';
import { Catalogo } from './catalogo/catalogo';
import { ProductoDetalles } from './producto-detalles/producto-detalles';
import { Carrito } from './carrito/carrito';
import { Pedido } from './pedido/pedido';

export const routes: Routes = [
  { path: '', pathMatch: 'full', redirectTo: 'catalogo' },
  { path: 'catalogo', component: Catalogo },
  { path: 'libros', pathMatch: 'full', redirectTo: 'catalogo' },
  { path: 'producto/:id', component: ProductoDetalles },
  { path: 'carrito', component: Carrito },
  { path: 'pedido', component: Pedido },
  { path: '**', redirectTo: 'catalogo' },
];
