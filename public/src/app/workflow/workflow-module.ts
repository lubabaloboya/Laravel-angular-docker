import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';

// import { BrowserModule } from '@angular/platform-browser';
import { FormsModule,ReactiveFormsModule } from '@angular/forms';
import { HttpClientModule } from '@angular/common/http';

//import { routes } from '../app.routes';
import { WorkflowList } from '../workflow/workflow-list/workflow-list';
import { WorkflowDetail } from '../workflow/workflow-detail/workflow-detail';
import { TaskItem } from '../workflow/task-item/task-item';
import { StepItem } from '../workflow/step-item/step-item';

import { WorkflowCreate } from '../workflow/workflow-create/workflow-create';
import { WorkflowEdit } from '../workflow/workflow-edit/workflow-edit';


@NgModule({
  declarations: [
  ],
  imports: [
    CommonModule,
    FormsModule,
    HttpClientModule,
    ReactiveFormsModule,
    WorkflowList,
    WorkflowDetail,
    TaskItem,
    StepItem,
    WorkflowCreate,
    WorkflowEdit,
  ]
})
export class WorkflowModule { }
