import { Component, signal } from '@angular/core';
import { DecimalPipe } from '@angular/common';
import { ActivatedRoute } from '@angular/router';
import { ServicioTienda } from '../servicio-tienda';
import { Libro, Variante } from '../model/libro';
@Component({ imports: [DecimalPipe], selector: 'app-libro-detalles', styleUrl: './libro-detalles.css', templateUrl: './libro-detalles.html' })
export class LibroDetalles {
  producto = signal<Libro | null>(null); variante = signal<Variante | null>(null); cargando = signal(true); error = signal(''); mensaje = signal('');
  constructor(route: ActivatedRoute, private servicio: ServicioTienda) { const id = Number(route.snapshot.paramMap.get('id')); if (!id) { this.error.set('Prenda no encontrada'); this.cargando.set(false); } else { servicio.obtenerProducto(id).subscribe({ next: p => { this.producto.set(p); this.variante.set(p.variantes?.[0] || null); this.cargando.set(false); }, error: e => { this.error.set(e.status === 404 ? 'Prenda no encontrada' : 'No se pudo cargar la ficha'); this.cargando.set(false); } }); } }
  seleccionar(v: Variante) { this.variante.set(v); }
  agregar() { const v = this.variante(); if (v) this.servicio.agregarProductoCarrito(v.id).subscribe({ next: r => this.mensaje.set(r.mensaje), error: e => this.mensaje.set(e.error?.mensaje || 'No se pudo añadir') }); }
}
