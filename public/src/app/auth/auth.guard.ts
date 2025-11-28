import { Injectable } from '@angular/core';
import { CanActivate, Router } from '@angular/router';
import { AuthService } from './auth.service';

@Injectable({
  providedIn: 'root'
})
export class AuthGuard implements CanActivate {
  constructor(
    private authService: AuthService,
    private router: Router
  ) {}

  canActivate(): boolean {
    // Check if user is authenticated
    if (this.authService.isAuthenticated) {
      return true;
    }

    // If not authenticated, redirect to login
    this.router.navigate(['/auth/login']);
    return false;
  }
}
