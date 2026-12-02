import { routes } from './app.routes';
import { ProductoDetalles } from './producto-detalles/producto-detalles';

describe('rutas de tienda', () => {
  it('mantiene libros únicamente como redirección completa', () => {
    expect(routes.find(ruta => ruta.path === 'libros')).toEqual({
      path: 'libros', pathMatch: 'full', redirectTo: 'catalogo',
    });
    expect(routes.find(ruta => ruta.path === 'catalogo')?.component).toBeDefined();
  });
  it('mantiene la ficha con el id en la URL', () => {
    const ruta = routes.find((candidata) => candidata.path === 'producto/:id');
    expect(ruta?.component).toBe(ProductoDetalles);
  });

  it('redirige la entrada al catálogo', () => {
    const ruta = routes.find((candidata) => candidata.path === '');
    expect(ruta?.redirectTo).toBe('catalogo');
  });

  it('mantiene la ruta de pedido', () => {
    expect(routes.some((candidata) => candidata.path === 'pedido')).toBe(true);
  });
});
