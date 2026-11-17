import { Component, OnInit, OnDestroy, inject, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ActivatedRoute } from '@angular/router';
import { HttpErrorResponse } from '@angular/common/http';
import { ReplaySubject, takeUntil } from 'rxjs';

import { BreadcrumbComponent } from '../../../shared/components/breadcrumb.component/breadcrumb.component';
import { LogListComponent } from '../../logs/log-list.component/log-list.component';
import { UserDetailsViewComponent } from '../user-details-view.component/user-details-view.component';
import { UserFormComponent } from '../user-form.component/user-form.component';
import { UserPermissionsFormComponent } from '../user-permissions-form.component/user-permissions-form.component';

import { UserService } from '../../../shared/services/user.service';

import { TabsModule } from 'primeng/tabs';
import { ToastModule } from 'primeng/toast';
import { ConfirmDialogModule } from 'primeng/confirmdialog';
import { MessageService, ConfirmationService } from 'primeng/api';
import { DialogService } from 'primeng/dynamicdialog';

import { User } from '../../../shared/interface/user';

@Component({
  selector: 'app-user-details',
  standalone: true,
  imports: [
    CommonModule,
    TabsModule,
    ToastModule,
    ConfirmDialogModule,
    BreadcrumbComponent,
    UserDetailsViewComponent,
    UserPermissionsFormComponent,
    LogListComponent,
    UserFormComponent,
  ],
  providers: [MessageService, ConfirmationService, DialogService],
  templateUrl: './user-details.component.html',
  styleUrls: ['./user-details.component.scss'],
})
export class UserDetailsComponent implements OnInit, OnDestroy {
  private readonly route = inject(ActivatedRoute);
  private readonly userService = inject(UserService);
  private readonly messageService = inject(MessageService);

  private readonly destroyed$ = new ReplaySubject<boolean>(1);

  readonly modify = signal(false);
  readonly user = new ReplaySubject<User>(1);

  id: number | null = null; // Zazwyczaj ID w user to number (zmień na string jeśli masz UUID)

  ngOnInit(): void {
    this.route.params.pipe(takeUntil(this.destroyed$)).subscribe((params) => {
      this.id = params['id'] ? Number(params['id']) : null;
      this.loadUser();
    });
  }

  ngOnDestroy(): void {
    this.destroyed$.next(true);
    this.destroyed$.complete();
  }

  loadUser(): void {
    if (!this.id) {
      return;
    }

    this.userService
      .get(this.id)
      .pipe(takeUntil(this.destroyed$))
      .subscribe({
        next: (user: User) => {
          this.user.next(user);
        },
        error: (error: HttpErrorResponse) => {
          this.messageService.add({
            severity: 'error',
            summary: 'Nie udało się pobrać danych użytkownika',
            detail: error.status?.toString() ?? '',
            life: 2000,
          });
        },
      });
  }

  onModifyClosed(): void {
    this.modify.set(false);
    this.loadUser();
  }
}
