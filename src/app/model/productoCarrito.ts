import { Libro, Variante } from './libro';
export class ProductoCarrito { producto: Libro = {} as Libro; variante: Variante = {} as Variante; cantidad = 1; disponible = true; }
