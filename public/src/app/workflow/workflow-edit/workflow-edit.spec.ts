import { ComponentFixture, TestBed } from '@angular/core/testing';

import { WorkflowEdit } from './workflow-edit';

describe('WorkflowEdit', () => {
  let component: WorkflowEdit;
  let fixture: ComponentFixture<WorkflowEdit>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [WorkflowEdit]
    })
    .compileComponents();

    fixture = TestBed.createComponent(WorkflowEdit);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
