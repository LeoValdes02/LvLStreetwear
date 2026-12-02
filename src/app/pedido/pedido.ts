import { Component, signal } from '@angular/core';
import { DecimalPipe } from '@angular/common';
import { FormsModule, NgForm } from '@angular/forms';
import { RouterLink } from '@angular/router';
import { ServicioTienda } from '../servicio-tienda';
import { LineaCarrito } from '../model/linea-carrito';
import { PedidoUsuario } from '../model/pedido-usuario';

@Component({ imports: [FormsModule, DecimalPipe, RouterLink], selector: 'app-pedido', styleUrl: './pedido.css', templateUrl: './pedido.html' })
export class Pedido {
  lineas = signal<LineaCarrito[]>([]);
  cargando = signal(true);
  enviando = signal(false);
  error = signal('');
  pedidoId = signal<number | null>(null);
  datos: PedidoUsuario = { nombre: '', direccion: '', codigoPostal: '', telefono: '', tipoTarjeta: '', numeroTarjeta: '', titular: '', caducidad: '', clave: crypto.randomUUID() };
  mesActual = new Date().toLocaleDateString('sv-SE').slice(0, 7);

  constructor(private servicio: ServicioTienda) {}
  ngOnInit(): void {
    this.servicio.obtenerProductosCarrito().subscribe({
      next: lineas => { this.lineas.set(lineas); this.cargando.set(false); },
      error: () => { this.error.set('No se pudo cargar el carrito.'); this.cargando.set(false); },
    });
  }
  total(): number { return this.lineas().reduce((suma, linea) => suma + linea.cantidad * linea.producto.precio, 0); }
  confirmar(formulario: NgForm): void {
    if (formulario.invalid || !this.lineas().length || this.enviando() || this.datos.caducidad < this.mesActual) {
      formulario.control.markAllAsTouched();
      return;
    }
    this.error.set(''); this.enviando.set(true);
    this.servicio.registrarPedido(this.datos).subscribe({
      next: respuesta => { this.pedidoId.set(respuesta.pedidoId); this.lineas.set([]); this.datos.numeroTarjeta = ''; this.enviando.set(false); },
      error: error => { this.error.set(error.error?.mensaje || 'No se pudo registrar el pedido.'); this.enviando.set(false); },
    });
  }
}
