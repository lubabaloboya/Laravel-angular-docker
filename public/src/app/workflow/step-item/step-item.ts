import { Component, Input, Output, EventEmitter } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatSelectModule } from '@angular/material/select';
import { Step } from '../models/workflow.models';

@Component({
  selector: 'app-step-item',
  standalone: true,
  imports: [CommonModule, FormsModule, MatFormFieldModule, MatSelectModule],
  templateUrl: './step-item.html',
  styleUrls: ['./step-item.css']
})
export class StepItem {
  @Input() step!: Step;
  @Output() statusChange = new EventEmitter<'pending' | 'in-progress' | 'completed'>();

  statuses: ('pending' | 'in-progress' | 'completed')[] = [
    'pending', 'in-progress', 'completed'
  ];

  onStatusChange(newStatus: 'pending' | 'in-progress' | 'completed'): void {
    this.statusChange.emit(newStatus);
  }
}
