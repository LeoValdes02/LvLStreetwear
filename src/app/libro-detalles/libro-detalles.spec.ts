import { ComponentFixture, TestBed } from '@angular/core/testing';
import { ActivatedRoute } from '@angular/router';
import { LibroDetalles } from './libro-detalles';

describe('LibroDetalles', () => {
  let component: LibroDetalles;
  let fixture: ComponentFixture<LibroDetalles>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [LibroDetalles],
      providers: [{ provide: ActivatedRoute, useValue: { snapshot: { paramMap: { get: () => null } } } }],
    }).compileComponents();

    fixture = TestBed.createComponent(LibroDetalles);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
