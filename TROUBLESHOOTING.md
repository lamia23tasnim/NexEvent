# NexEvent Troubleshooting Guide - Organizer Features

## Quick Fix Reference

---

## ❌ Issue: Can't see "Organizer Workspace" in sidebar

### Symptoms
- Sidebar doesn't show organizer option
- Only see attendee or other options

### Solution
1. **Check User Role**
   - Go to database: `SELECT role FROM users WHERE id = ?`
   - Should be `'organizer'`

2. **Update Role if Needed**
   ```sql
   UPDATE users SET role = 'organizer' WHERE id = YOUR_USER_ID;
   ```

3. **Clear Cache & Log Out**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```
   Then log out and log back in

4. **Verify in Dashboard**
   - Check `/dashboard` - should show your role

---

## ❌ Issue: "Create New Event" button not showing

### Symptoms
- Organizer hub loads but no "Create New Event" button
- Can't find event creation form

### Possible Causes & Solutions

#### Cause 1: Role Middleware Issue
- **Check**: User role in database
- **Fix**:
  ```sql
  UPDATE users SET role = 'organizer' WHERE id = YOUR_USER_ID;
  ```

#### Cause 2: Route Not Registered
- **Check**: Confirm routes in `routes/web.php`
- **Fix**:
  ```bash
  php artisan route:list | grep events.create
  ```
  Should show the route

#### Cause 3: Cache Issue
- **Fix**:
  ```bash
  php artisan cache:clear
  php artisan route:cache --force
  ```

#### Cause 4: Middleware Configuration
- **Check**: `bootstrap/app.php` has role middleware
- **Verify**:
  ```php
  $middleware->alias([
      'role' => \App\Http\Middleware\EnsureUserHasRole::class,
  ]);
  ```

---

## ❌ Issue: Can't see Speakers list

### Symptoms
- Click on "Manage Speakers" but see empty page
- Or page doesn't load at all

### Possible Causes & Solutions

#### Cause 1: No Speakers Created Yet
- **Check**: Have you created any speakers?
- **Fix**: Click "Add Speaker" button and create one

#### Cause 2: Speaker Table Missing
- **Check**: Database has speakers table
- **Fix**:
  ```bash
  php artisan migrate --force
  ```

#### Cause 3: Route Issue
- **Check**: Run `php artisan route:list | grep speakers`
- **Should see**:
  - GET speakers → index
  - GET speakers/create → create
  - POST speakers → store
  - etc.

#### Cause 4: Authorization Denied
- **Check**: User role is 'organizer'
- **Error**: Should show 403 Forbidden
- **Fix**: Check role as described in "Can't see Organizer Workspace"

---

## ❌ Issue: Event Creation Form Doesn't Submit

### Symptoms
- Fill form but get validation errors repeatedly
- Or form submission fails silently

### Possible Causes & Solutions

#### Cause 1: Validation Errors
- **Check**: Error messages on form
- **Required Fields**:
  - Title (string, max 255)
  - Description (string)
  - Start Date & Time (format: YYYY-MM-DD HH:MM)
  - End Date & Time (must be after start date)
  - Location (string, max 255)
  - Visibility (public/private/invite_only)

- **Fix**:
  - Fill all required fields
  - Check date format
  - Ensure end date is after start date

#### Cause 2: CSRF Token Missing
- **Check**: Form has `@csrf`
- **Verify**: In `events/create.blade.php`
- **Fix**: Clear cookies and try again

#### Cause 3: Database Connection Issue
- **Check**: Database is running
- **Test**:
  ```bash
  php artisan tinker
  >>> DB::connection()->getPdo()
  ```

#### Cause 4: File Permissions
- **Check**: `storage/` directory is writable
- **Fix**:
  ```bash
  chmod -R 775 storage bootstrap/cache
  ```

---

## ❌ Issue: Speaker Creation Form Doesn't Submit

### Symptoms
- Click "Create Speaker" but form won't submit
- Validation errors appear

### Possible Causes & Solutions

#### Cause 1: Required Field Missing
- **Check**: Name field is filled (required)
- **Optional Fields**:
  - Title
  - Company
  - Bio
  - Photo URL

- **Fix**: At minimum, enter speaker name

#### Cause 2: Photo URL Invalid
- **Check**: If entering photo URL, must be valid URL
- **Fix**: 
  - Use full HTTP/HTTPS URL
  - Or leave blank (optional field)

#### Cause 3: CSRF Token Issue
- **Same as Event Creation** - see above

---

## ❌ Issue: Can't Edit Event/Speaker

### Symptoms
- Click Edit button but get error
- "Unauthorized" or 403 message

### Possible Causes & Solutions

#### Cause 1: Not the Owner
- **Check**: Did you create this event/speaker?
- **Only**: Event/speaker creator can edit
- **Exception**: Admins can edit anything

#### Cause 2: Role Changed
- **Check**: Still have 'organizer' role?
- **Fix**: Check user role in database
- **Update**: If needed:
  ```sql
  UPDATE users SET role = 'organizer' WHERE id = YOUR_ID;
  ```

#### Cause 3: Permission Issue
- **Check**: EventPolicy.php has correct logic
- **Verify**: Only creator OR admin can edit
- **Code**: 
  ```php
  public function update(User $user, Event $event): bool
  {
      return $user->id === $event->organizer_id || 
             $user->hasRole(User::ROLE_ADMIN);
  }
  ```

---

## ❌ Issue: Delete Button Doesn't Work

### Symptoms
- Click delete but nothing happens
- Or page refreshes without deleting

### Possible Causes & Solutions

#### Cause 1: JavaScript Confirmation Cancelled
- **Check**: Confirmation dialog appears
- **Fix**: Click "OK" in confirmation dialog

#### Cause 2: CSRF Token Issue
- **Check**: Form has `@csrf` and `@method('DELETE')`
- **Verify**: In both speakers/index and events views

#### Cause 3: Authorization Failed
- **Same as Edit Issue** - see above

#### Cause 4: Database Constraint Issue
- **Check**: Item has related records
- **Fix**: Delete related items first
- **Example**: Can't delete event with registrations

---

## ❌ Issue: Form Showing Old Data After Error

### Symptoms
- Submit form with errors
- Corrected data but shows old values

### Possible Causes & Solutions

#### Cause 1: old() Helper Not Used
- **Check**: Form inputs use `old()` helper
- **Should Be**:
  ```php
  <input value="{{ old('field_name', $model->field_name) }}" />
  ```

#### Cause 2: Redirect Not Flashing Data
- **Check**: Controller redirects with `withInput()`
- **Should Be**:
  ```php
  return back()->withInput()->withErrors($errors);
  ```

---

## 🔍 Debugging Tips

### Enable Query Logging
```php
// In routes/web.php or controller
DB::listen(function($query) {
    \Log::info($query->sql, $query->bindings);
});
```

### Check Laravel Logs
```bash
tail -f storage/logs/laravel.log
```

### Verify Routes
```bash
php artisan route:list | grep -E 'events|speakers'
```

### Check Middleware Registration
```bash
php artisan tinker
>>> Route::middlewareGroup('web')
```

### Test Authorization Manually
```php
php artisan tinker
>>> $user = User::find(YOUR_ID);
>>> $user->hasRole('organizer')
>>> $event = Event::find(EVENT_ID);
>>> Gate::authorize('update', $event)
```

---

## 🔧 Common Commands

### Clear All Caches
```bash
php artisan cache:clear
php artisan route:cache --force
php artisan config:clear
php artisan view:cache --force
```

### Run Database Migrations
```bash
php artisan migrate
php artisan migrate --force (production)
php artisan migrate:fresh (reset all)
```

### Seed Test Data
```bash
php artisan db:seed
php artisan db:seed --class=SpeakerSeeder
```

### Create Test User as Organizer
```bash
php artisan tinker
>>> User::create([
    'name' => 'Test Organizer',
    'email' => 'organizer@test.com',
    'password' => Hash::make('password'),
    'role' => 'organizer'
])
```

---

## 📊 Database Checks

### Verify Tables Exist
```sql
SHOW TABLES LIKE '%speaker%';
SHOW TABLES LIKE '%event%';
```

### Check User Roles
```sql
SELECT id, name, email, role FROM users;
```

### Check Events
```sql
SELECT id, title, organizer_id, status, visibility FROM events;
```

### Check Speakers
```sql
SELECT id, name, title, company FROM speakers;
```

---

## 🆘 When All Else Fails

### Complete Reset Procedure

```bash
# 1. Clear everything
php artisan cache:clear
php artisan route:cache --force
php artisan config:clear
php artisan view:cache --force

# 2. Fresh migrations (WARNING: Deletes all data)
php artisan migrate:fresh --force

# 3. Seed dummy data
php artisan db:seed

# 4. Restart queue if using jobs
php artisan queue:restart

# 5. Clear browser cache
# (In browser: Ctrl+Shift+Delete or Cmd+Shift+Delete)

# 6. Restart PHP-FPM
sudo systemctl restart php-fpm

# 7. Restart web server (if using one)
php artisan serve
```

---

## 📞 Support Checklist

Before contacting support, try:
- [ ] Clear cache: `php artisan cache:clear`
- [ ] Check user role in database
- [ ] Verify migrations ran: `php artisan migrate:status`
- [ ] Check error logs: `storage/logs/laravel.log`
- [ ] Try in incognito/private mode
- [ ] Test with different browser
- [ ] Verify database connection
- [ ] Check file permissions on `storage/` and `bootstrap/cache/`

---

**Last Updated**: January 2, 2026
**Version**: 1.0
