import { Component, OnDestroy, OnInit, inject, input, signal, Input } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { Observable, ReplaySubject, takeUntil } from 'rxjs';

import { TableModule } from 'primeng/table';
import { TooltipModule } from 'primeng/tooltip';
import { PaginatorModule, PaginatorState } from 'primeng/paginator';

import { DetailComponent } from '../../../shared/components/details/detail/detail.component';
import { LogService, LogEntityType } from '../../../shared/services/log.service';
import { AuthService } from '../../../shared/services/auth.service';

import { CountedAndPaginated } from '../../../shared/interface/response/counted-and-paginated';
import { Log, LogDiff, SimpleDiff, ArrayDiff } from '../../../shared/interface/log';
import { Employee } from '../../../shared/interface/employee';
import { User } from '../../../shared/interface/user';

export interface LoggableEntity {
  uuid?: string;
  id?: number | string;
  createdAt?: string;
}

@Component({
  selector: 'app-log-list',
  standalone: true,
  imports: [
    CommonModule,
    RouterModule,
    TableModule,
    TooltipModule,
    PaginatorModule,
    DetailComponent,
  ],
  templateUrl: './log-list.component.html',
  styleUrls: ['./log-list.component.scss'],
})
export class LogListComponent implements OnInit, OnDestroy {
  private readonly logService = inject(LogService);
  private readonly auth = inject(AuthService);

  readonly entityType = input.required<LogEntityType>();
  readonly entity = input.required<Observable<LoggableEntity>>();

  readonly logs = signal<Log[]>([]);
  readonly total = signal(0);
  readonly pageIndex = signal(0);
  readonly pageSize = signal(10);
  readonly createdAt = signal<string | undefined>(undefined);

  private readonly currentIdentifier = signal<string | null>(null);
  private readonly destroyed$ = new ReplaySubject<boolean>(1);

  readonly isLimitedAccess = (_diff: LogDiff): boolean => false;

  ngOnInit(): void {
    this.logService
      .getLogListSubject()
      .pipe(takeUntil(this.destroyed$))
      .subscribe((result: CountedAndPaginated<Log>) => {
        this.logs.set(result.items);
        this.total.set(result.pagination.total);
      });

    this.entity()
      .pipe(takeUntil(this.destroyed$))
      .subscribe((entity) => {
        const identifier = entity.uuid ?? (entity.id !== undefined ? String(entity.id) : null);

        this.currentIdentifier.set(identifier);
        this.createdAt.set(entity.createdAt);
        this.loadLogs();
      });
  }

  ngOnDestroy(): void {
    this.destroyed$.next(true);
    this.destroyed$.complete();
  }

  onPageChange(event: PaginatorState): void {
    this.pageIndex.set(event.page ?? 0);
    this.pageSize.set(event.rows ?? 10);
    this.loadLogs();
  }

  private loadLogs(): void {
    const identifier = this.currentIdentifier();
    if (!identifier) return;

    this.logService.loadLogList(this.entityType(), identifier, this.pageIndex(), this.pageSize());
  }

  readonly isArrayDiff = (diff: LogDiff): diff is ArrayDiff =>
    Array.isArray((diff as ArrayDiff).records);

  readonly isSimpleDiff = (diff: LogDiff): diff is SimpleDiff =>
    !Array.isArray((diff as ArrayDiff).records);

  readonly isIdDiff = (diff: LogDiff): boolean => diff.displayName === 'Identyfikator';

  @Input() employee!: Observable<Employee>;
  @Input() user!: Observable<User>;

  onImgError(event: Event): void {
    const target = event.target as HTMLImageElement;
    target.src = '/assets/avatar.png';
  }
}
