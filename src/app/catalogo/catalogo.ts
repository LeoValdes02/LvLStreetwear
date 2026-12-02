import { Component, signal } from '@angular/core';
import { DecimalPipe } from '@angular/common';
import { RouterLink } from '@angular/router';
import { ServicioTienda } from '../servicio-tienda';
import { Producto, Variante } from '../model/producto';

@Component({
  imports: [RouterLink, DecimalPipe],
  selector: 'app-catalogo',
  styleUrl: './catalogo.css',
  templateUrl: './catalogo.html',
})
export class Catalogo {
  productos = signal<Producto[]>([]);
  categoria = signal('');
  cargando = signal(true);
  error = signal('');
  mensaje = signal('');

  constructor(private readonly servicioTienda: ServicioTienda) {}

  ngOnInit(): void { this.cargar(); }

  cargar(): void {
    this.cargando.set(true);
    this.error.set('');
    this.servicioTienda.obtenerProductos(this.categoria() || undefined).subscribe({
      next: (productos) => { this.productos.set(productos); this.cargando.set(false); },
      error: () => { this.error.set('No se pudo cargar el DROP 001.'); this.cargando.set(false); },
    });
  }

  filtrar(categoria: string): void { this.categoria.set(categoria); this.cargar(); }

  varianteDisponible(producto: Producto): Variante | undefined {
    return producto.variantes.find((variante) => variante.stock > 0);
  }

  agregarAlCarrito(variante: Variante): void {
    this.mensaje.set('');
    this.servicioTienda.agregarProductoCarrito(variante.id).subscribe({
      next: (respuesta) => this.mensaje.set(respuesta.mensaje),
      error: (error) => this.mensaje.set(error.error?.mensaje || 'No se pudo añadir al carrito.'),
    });
  }
}
