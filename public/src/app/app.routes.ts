import { Routes } from '@angular/router';

import { WorkflowList } from './workflow/workflow-list/workflow-list';
import { WorkflowDetail } from './workflow/workflow-detail/workflow-detail';
import { WorkflowCreate } from './workflow/workflow-create/workflow-create';
import { WorkflowEdit } from './workflow/workflow-edit/workflow-edit';
import { Layout } from './layout/layout';
import { LoginComponent } from './auth/login/login.component';
import { RegisterComponent } from './auth/register/register.component';
import { AuthGuard } from './auth/auth.guard';
//import { NotFound } from './core/not-found/not-found';

export const routes: Routes = [
  // Default redirect
  { path: '', redirectTo: '/auth/login', pathMatch: 'full' },
  
  {
    path: 'auth',
    children: [
      { path: 'login', component: LoginComponent, title: 'Login' },
      { path: 'register', component: RegisterComponent, title: 'Register' },
      { path: '', redirectTo: '/auth/login', pathMatch: 'full' }
    ]
  },
  {
    path: 'workflows',
    component: Layout,
    canActivate: [AuthGuard],
    children: [
      { path: '', component: WorkflowList, title: 'Workflows' },
      { path: 'create', component: WorkflowCreate, title: 'Create Workflow' },
      { path: ':id', component: WorkflowDetail, title: 'Workflow Details' },
      { path: ':id/edit', component: WorkflowEdit, title: 'Edit Workflow' },
    ]
  },
  
  // 404 Not Found
  //{ path: '**', component: NotFound, title: 'Page Not Found' }
];