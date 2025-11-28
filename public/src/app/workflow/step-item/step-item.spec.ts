import { ComponentFixture, TestBed } from '@angular/core/testing';

import { StepItem } from './step-item';

describe('StepItem', () => {
  let component: StepItem;
  let fixture: ComponentFixture<StepItem>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [StepItem]
    })
    .compileComponents();

    fixture = TestBed.createComponent(StepItem);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
