import { Routes } from '@angular/router';
import { Libros } from './libros/libros';
import { LibroDetalles } from './libro-detalles/libro-detalles';
import { Carrito } from './carrito/carrito';
import { Pedido } from './pedido/pedido';

export const routes: Routes = [
    {path : "", pathMatch: "full", redirectTo: "libros"},
    {path : "libros", component: Libros},
    {path : "producto/:id", component: LibroDetalles},
    {path : "libro-detalles", component: LibroDetalles},
    {path : "carrito", component: Carrito},
    {path : "pedido", component: Pedido},
];
