import { Variante } from './producto';

export interface LineaCarrito {
  producto: {
    id: number;
    nombre: string;
    precio: number;
    imagenPrincipal: string | null;
  };
  variante: Variante;
  cantidad: number;
  disponible: boolean;
}
