import { Component, EventEmitter, input, Output, inject } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { ReplaySubject, takeUntil } from 'rxjs';

import { ButtonModule } from 'primeng/button';
import { CardModule } from 'primeng/card';
import { MessageService, ConfirmationService } from 'primeng/api';
import { ConfirmDialogModule } from 'primeng/confirmdialog';
import { ToastModule } from 'primeng/toast';

import { DetailComponent } from '../../../shared/components/details/detail/detail.component';
import { UserService } from '../../../shared/services/user.service';
import { User } from '../../../shared/interface/user';

@Component({
  selector: 'app-user-details-view',
  standalone: true,
  imports: [
    CommonModule,
    RouterModule,
    ButtonModule,
    CardModule,
    ConfirmDialogModule,
    ToastModule,
    DetailComponent,
  ],
  providers: [MessageService, ConfirmationService],
  templateUrl: './user-details-view.component.html',
  styleUrls: ['./user-details-view.component.scss'],
})
export class UserDetailsViewComponent {
  private readonly dialogConfirmation = inject(ConfirmationService);
  private readonly messageService = inject(MessageService);
  private readonly userService = inject(UserService);

  private readonly destroyed$ = new ReplaySubject<boolean>(1);

  readonly user = input<User | null>(null);
  @Output() modifyClicked = new EventEmitter<void>();

  ngOnDestroy(): void {
    this.destroyed$.next(true);
    this.destroyed$.complete();
  }

  modify(): void {
    this.modifyClicked.emit();
  }

  delete(): void {
    const userData = this.user();
    if (!userData) {
      return;
    }

    this.dialogConfirmation.confirm({
      message: `Czy na pewno chcesz usunąć użytkownika ${userData.email}?`,
      header: 'Potwierdzenie',
      icon: 'pi pi-exclamation-triangle',
      acceptLabel: 'Tak',
      rejectLabel: 'Nie',
      accept: () => {
        this.userService
          .delete(userData.id)
          .pipe(takeUntil(this.destroyed$))
          .subscribe({
            next: () => {
              this.messageService.add({
                severity: 'success',
                summary: 'Pomyślnie usunięto użytkownika',
                life: 2000,
              });
            },
            error: (response) => {
              this.messageService.add({
                severity: 'error',
                summary: response.error?.error?.text ?? 'Błąd',
                detail: response.status?.toString() ?? '',
                life: 2000,
              });
            },
          });
      },
    });
  }
}
