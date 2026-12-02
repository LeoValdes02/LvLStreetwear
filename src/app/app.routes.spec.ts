import { routes } from './app.routes';
import { ProductoDetalles } from './producto-detalles/producto-detalles';

describe('rutas de tienda', () => {
  it('mantiene la ficha con el id en la URL', () => {
    const ruta = routes.find((candidata) => candidata.path === 'producto/:id');
    expect(ruta?.component).toBe(ProductoDetalles);
  });

  it('redirige la entrada al catálogo', () => {
    const ruta = routes.find((candidata) => candidata.path === '');
    expect(ruta?.redirectTo).toBe('libros');
  });

  it('mantiene la ruta de pedido', () => {
    expect(routes.some((candidata) => candidata.path === 'pedido')).toBe(true);
  });
});
