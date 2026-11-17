import { Component, EventEmitter, OnInit, Output, inject, input, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormBuilder, FormGroup, ReactiveFormsModule, Validators } from '@angular/forms';
import { ReplaySubject, takeUntil } from 'rxjs';

import { InputTextModule } from 'primeng/inputtext';
import { ButtonModule } from 'primeng/button';
import { CardModule } from 'primeng/card';
import { MessageService } from 'primeng/api';
import { ToastModule } from 'primeng/toast';

import { UserService } from '../../../shared/services/user.service';
import { User } from '../../../shared/interface/user';

@Component({
  selector: 'app-user-form',
  standalone: true,
  imports: [
    CommonModule,
    ReactiveFormsModule,
    InputTextModule,
    ButtonModule,
    CardModule,
    ToastModule,
  ],
  providers: [MessageService],
  templateUrl: './user-form.component.html',
  styleUrl: './user-form.component.scss',
})
export class UserFormComponent implements OnInit {
  private readonly fb = inject(FormBuilder);
  private readonly userService = inject(UserService);
  private readonly messageService = inject(MessageService);

  private readonly destroyed$ = new ReplaySubject<boolean>(1);

  readonly userData = input<User | null>(null);
  @Output() formClosed = new EventEmitter<void>();

  readonly loading = signal(false);
  form!: FormGroup;

  ngOnInit(): void {
    const currentData = this.userData();

    this.form = this.fb.group({
      email: [currentData?.email ?? '', [Validators.required, Validators.email]],
    });
  }

  ngOnDestroy(): void {
    this.destroyed$.next(true);
    this.destroyed$.complete();
  }

  submit(): void {
    if (this.form.invalid) {
      this.form.markAllAsTouched();
      return;
    }

    const currentData = this.userData();
    if (!currentData) {
      return;
    }

    this.loading.set(true);
    const updatedValues = this.form.value;

    this.userService
      .update(currentData.id, updatedValues)
      .pipe(takeUntil(this.destroyed$))
      .subscribe({
        next: () => {
          this.loading.set(false);
          this.messageService.add({
            severity: 'success',
            summary: 'Sukces',
            detail: 'Zaktualizowano dane użytkownika',
            life: 2000,
          });
          this.formClosed.emit();
        },
        error: (response) => {
          this.loading.set(false);
          this.messageService.add({
            severity: 'error',
            summary: 'Błąd',
            detail: response?.error?.message ?? 'Nie udało się zapisać zmian',
            life: 2000,
          });
        },
      });
  }

  cancel(): void {
    this.formClosed.emit();
  }
}
