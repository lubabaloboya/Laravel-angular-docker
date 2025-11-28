import { Injectable } from '@angular/core';
import { Workflow, Task, Step } from '../models/workflow.models';
import { of, Observable } from 'rxjs';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { inject } from '@angular/core';
import { AuthService } from '../../auth/auth.service';

@Injectable({
  providedIn: 'root'
})
export class WorkflowService {
  private http = inject(HttpClient);
  private authService = inject(AuthService);
  private apiBaseUrl = '/api';

  private getHeaders(): HttpHeaders {
    const token = this.authService.getToken();
    return new HttpHeaders({
      'Content-Type': 'application/json',
      'Authorization': token ? `Bearer ${token}` : ''
    });
  }

  getWorkflows(): Observable<Workflow[]> {
    return this.http.get<Workflow[]>(`${this.apiBaseUrl}/workflows`, { headers: this.getHeaders() });
  }

  getWorkflowById(id: number): Observable<Workflow | undefined> {
    return this.http.get<Workflow>(`${this.apiBaseUrl}/workflows/${id}`, { headers: this.getHeaders() });
  }

  updateTaskStatus(workflowId: number, taskId: number, status: 'pending' | 'in-progress' | 'completed' | 'blocked'): Observable<boolean> {
    return this.http.patch(`${this.apiBaseUrl}/workflows/${workflowId}/tasks/${taskId}/status`, 
      { status }, 
      { headers: this.getHeaders() }
    ) as unknown as Observable<boolean>;
  }

  updateStepStatus(workflowId: number, taskId: number, stepId: number, status: 'pending' | 'in-progress' | 'completed'): Observable<boolean> {
    return this.http.patch(`${this.apiBaseUrl}/workflows/${workflowId}/tasks/${taskId}/steps/${stepId}/status`, 
      { status }, 
      { headers: this.getHeaders() }
    ) as unknown as Observable<boolean>;
  }

  createWorkflow(workflow: Partial<Workflow>): Observable<Workflow> {
    return this.http.post<Workflow>(`${this.apiBaseUrl}/workflows`, workflow, { headers: this.getHeaders() });
  }

  updateWorkflow(id: number, updates: Partial<Workflow>): Observable<boolean> {
    return this.http.put(`${this.apiBaseUrl}/workflows/${id}`, updates, { headers: this.getHeaders() }) as unknown as Observable<boolean>;
  }
}