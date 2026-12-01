import { Component, signal } from '@angular/core';
import { DecimalPipe } from '@angular/common';
import { RouterLink } from '@angular/router';
import { ServicioTienda } from '../servicio-tienda';
import { Libro } from '../model/libro';

@Component({ imports: [RouterLink, DecimalPipe], selector: 'app-libros', styleUrl: './libros.css', templateUrl: './libros.html' })
export class Libros {
  libros = signal<Libro[]>([]); categoria = signal(''); cargando = signal(true); error = signal(''); mensaje = signal('');
  constructor(private servicioTienda: ServicioTienda) {}
  ngOnInit() { this.cargar(); }
  cargar() { this.cargando.set(true); this.servicioTienda.obtenerLibros(this.categoria() || undefined).subscribe({ next: r => { this.libros.set(r); this.cargando.set(false); }, error: () => { this.error.set('No se pudo cargar el DROP 001.'); this.cargando.set(false); } }); }
  filtrar(categoria: string) { this.categoria.set(categoria); this.cargar(); }
  agregarAlCarrito(varianteId: number) { this.servicioTienda.agregarProductoCarrito(varianteId).subscribe({ next: r => this.mensaje.set(r.mensaje), error: e => this.mensaje.set(e.error?.mensaje || 'No se pudo añadir') }); }
}
