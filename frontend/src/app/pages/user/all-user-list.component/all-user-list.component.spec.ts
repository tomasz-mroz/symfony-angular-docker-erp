import { ComponentFixture, TestBed } from '@angular/core/testing';

import { AllUserListComponent } from './all-user-list.component';

describe('AllUserListComponent', () => {
  let component: AllUserListComponent;
  let fixture: ComponentFixture<AllUserListComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [AllUserListComponent],
    }).compileComponents();

    fixture = TestBed.createComponent(AllUserListComponent);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
