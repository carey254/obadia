# OBADIA - Testing Checklist

## ✅ Application Status: READY FOR TESTING

### Server Status
- ✅ Laravel server running on http://127.0.0.1:8000
- ✅ All routes registered correctly
- ✅ No linter errors

## 🧪 Testing Guide

### 1. Access the Application
- Open browser: **http://127.0.0.1:8000**
- Login or Register a new account

### 2. Test Dashboard Features

#### Monthly Breakdown (NEW!)
- [ ] Select different months from dropdown (top right)
- [ ] Verify "November 2025 Breakdown" shows:
  - November Income (paid tasks only)
  - November Expenses
  - November Balance (Income - Expenses)
  - November Pending (unpaid tasks)
- [ ] Change month and verify numbers update correctly

#### All-Time Totals
- [ ] Check "Total Income" card (all-time)
- [ ] Check "Total Expenses" card (all-time)
- [ ] Check "Balance" card (all-time)
- [ ] Check "Pending Payments" card (all-time)

#### Quick Stats
- [ ] Verify "This Week Income" shows current week
- [ ] Verify "This Week Expenses" shows current week
- [ ] Verify "This Month Income" shows current month
- [ ] Verify "This Month Tasks" count

### 3. Test Task Management

#### Create Task
- [ ] Click "+ Add New Task"
- [ ] Fill in all fields:
  - Employer (MACFLEX/JUJA/MERU or new)
  - Task Description
  - Pages
  - Rate
  - Date
  - Deadline (optional)
  - Status (Pending/Unpaid/Paid)
  - Notes (optional)
- [ ] Submit and verify success message
- [ ] Check task appears in task list

#### View Tasks
- [ ] Verify tasks appear in dashboard
- [ ] Check "Show All Tasks" button works
- [ ] Test search functionality
- [ ] Test filters (Employer, Status, Due Tasks)
- [ ] Verify deadline column shows correctly

#### Bulk Operations
- [ ] Select multiple tasks (checkboxes)
- [ ] Verify bulk actions bar appears
- [ ] Test "Mark as Paid" on multiple tasks
- [ ] Test "Mark as Unpaid" on multiple tasks
- [ ] Test "Mark as Pending" on multiple tasks
- [ ] Test "Delete" on multiple tasks

#### Export
- [ ] Click "Export CSV" button
- [ ] Verify CSV file downloads
- [ ] Open CSV and verify data is correct

### 4. Test Income History Protection
- [ ] Create a task with status "Paid"
- [ ] Verify income appears in dashboard
- [ ] Delete the paid task
- [ ] Verify income STILL shows in dashboard (protected!)

### 5. Test Monthly Breakdown
- [ ] Create tasks in November with different statuses
- [ ] Create expenses in November
- [ ] Select "November" from month dropdown
- [ ] Verify November Breakdown shows:
  - Correct income for November
  - Correct expenses for November
  - Correct balance (income - expenses)
  - Correct pending amount

### 6. Test Search Functionality
- [ ] Search for task by description
- [ ] Search for task by employer name
- [ ] Search for task by notes
- [ ] Verify results filter correctly

### 7. Test Mobile Responsiveness
- [ ] Open on mobile device or resize browser
- [ ] Verify all buttons are clickable
- [ ] Verify tables scroll horizontally
- [ ] Verify filters stack vertically
- [ ] Verify cards resize properly

### 8. Test Data Validation
- [ ] Try to create task with empty fields (should show errors)
- [ ] Try negative pages (should show error)
- [ ] Try negative rate (should show error)
- [ ] Try future date (should show error)
- [ ] Try deadline before task date (should show error)
- [ ] Verify error messages are clear and helpful

## 🐛 Known Issues to Check

- [ ] Verify income history is created when task marked as paid
- [ ] Verify monthly breakdown updates when month changes
- [ ] Verify all-time totals don't change when viewing different months
- [ ] Verify export includes all data correctly

## 📊 Expected Results

### Dashboard Should Show:
1. **All-Time Cards**: Total income, expenses, balance, pending (never changes)
2. **Monthly Breakdown**: Changes based on selected month
3. **Quick Stats**: Current week/month stats (always current)
4. **Charts**: Visual representation of data

### Task Page Should Show:
1. **Current month tasks** by default
2. **Due tasks** from any month (if deadline approaching)
3. **All tasks** when "Show All" is clicked
4. **Search results** when searching
5. **Filtered results** when filters applied

## 🚀 Quick Test Commands

```bash
# Check server is running
netstat -ano | findstr :8000

# Clear cache if needed
php artisan config:clear
php artisan cache:clear

# Check routes
php artisan route:list
```

## ✅ Ready to Test!

**Access your application at: http://127.0.0.1:8000**

All features are implemented and ready for testing!

