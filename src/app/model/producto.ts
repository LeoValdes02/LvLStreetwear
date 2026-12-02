export interface Variante {
  id: number;
  talla: string;
  color: string;
  stock: number;
}

export interface Producto {
  id: number;
  sku: string;
  nombre: string;
  descripcion: string;
  marca: string;
  categoria: string;
  precio: number;
  imagenPrincipal: string | null;
  variantes: Variante[];
}
