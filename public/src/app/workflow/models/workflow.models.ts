export interface Workflow {
  id: number;
  name: string;
  description: string;
  tasks: Task[];
  created_at: string;
  updated_at: string;
}

export interface Task {
  id: number;
  name: string;
  description: string;
  status: 'pending' | 'in-progress' | 'completed' | 'blocked';
  steps: Step[];
  due_date?: string;
  assignee?: string;
}

export interface Step {
  id: number;
  name: string;
  description: string;
  status: 'pending' | 'in-progress' | 'completed';
  order: number;
}