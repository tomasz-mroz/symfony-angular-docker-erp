import { Component, input, inject, OnInit, signal, OnDestroy } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ReplaySubject, takeUntil } from 'rxjs';

import { ButtonModule } from 'primeng/button';
import { CardModule } from 'primeng/card';
import { ToastModule } from 'primeng/toast';
import { MessageService } from 'primeng/api';

import { UserService } from '../../../shared/services/user.service';
import { AuthService } from '../../../shared/services/auth.service';

@Component({
  selector: 'app-user-permissions-form',
  standalone: true,
  imports: [CommonModule, FormsModule, ButtonModule, CardModule, ToastModule],
  providers: [MessageService],
  templateUrl: './user-permissions-form.component.html',
  styleUrl: './user-permissions-form.component.scss',
})
export class UserPermissionsFormComponent implements OnInit, OnDestroy {
  private readonly userService = inject(UserService);
  private readonly authService = inject(AuthService);
  private readonly messageService = inject(MessageService);

  private readonly destroyed$ = new ReplaySubject<boolean>(1);

  readonly userId = input.required<number>();
  readonly initialPermissions = input<Record<string, string>>({});

  // Słownik z konfiguracji (moduły i poziomy) pobierany z endpointu /api/permissions
  modulesConfig: Record<string, string> = {
    magazyn: 'Magazyn',
    produkcja: 'Produkcja',
    kadry: 'Kadry',
    system: 'System',
    zlecenia: 'Zlecenia',
    produkty: 'Produkty',
    pracownicy: 'Pracownicy',
  };

  levelsConfig: Record<string, string> = {
    none: 'Brak dostępu',
    read: 'Odczyt',
    write: 'Zapis / Edycja',
    full: 'Pełne uprawnienia',
  };

  permissionsForm: Record<string, string> = {};
  readonly loading = signal(false);

  ngOnInit(): void {
    // Inicjalizujemy formularz uprawnieniami przekazanymi z rodzica
    this.permissionsForm = { ...this.initialPermissions() };

    // Opcjonalnie pobieramy dynamiczną konfigurację z endpointu /api/permissions
    this.authService
      .getProfile()
      .pipe(takeUntil(this.destroyed$))
      .subscribe((profile) => {
        if (profile?.config?.permissions) {
          // Jeśli backend zwraca pełną strukturę z YAML-a
          // Możesz dostosować parsowanie, jeśli profil zawiera sekcję config
        }
      });
  }

  ngOnDestroy(): void {
    this.destroyed$.next(true);
    this.destroyed$.complete();
  }

  onPermissionChange(moduleKey: string, value: string): void {
    this.permissionsForm[moduleKey] = value;
  }

  save(): void {
    const id = this.userId();
    if (!id) return;

    this.loading.set(true);

    this.userService
      .updatePermissions(id, this.permissionsForm)
      .pipe(takeUntil(this.destroyed$))
      .subscribe({
        next: () => {
          this.loading.set(false);
          this.messageService.add({
            severity: 'success',
            summary: 'Sukces',
            detail: 'Uprawnienia zostały zaktualizowane',
            life: 2000,
          });
        },
        error: () => {
          this.loading.set(false);
          this.messageService.add({
            severity: 'error',
            summary: 'Błąd',
            detail: 'Nie udało się zapisać uprawnień',
            life: 2000,
          });
        },
      });
  }
}
