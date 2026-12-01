export interface Variante { id: number; talla: string; color: string; stock: number; }
export class Libro { id = -1; sku?: string; nombre?: string; descripcion?: string; marca?: string; categoria?: string; precio?: number; activo?: boolean; fechaAlta?: Date | string; imagenPrincipal?: string; variantes?: Variante[]; }
