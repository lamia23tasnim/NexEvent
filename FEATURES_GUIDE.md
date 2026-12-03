# NexEvent - Complete Feature Guide

## Overview
NexEvent is a comprehensive event management platform with organizer and attendee features including event creation, registrations, sessions, announcements, resources, notifications, certificates, and more.

---

## ✅ Implemented Features

### 1. **Event Management**
- ✅ Create, edit, delete events (organizers only)
- ✅ Event visibility (Public, Private, Invite Only with invite codes)
- ✅ Event categories and tags
- ✅ Event capacity management
- ✅ Event search and filtering
- ✅ Auto-published events (set status to 'published' on creation)
- ✅ Event organizer assignment

**Location**: `/events` - View all events  
**Organizer**: `/events/create` - Create new event  
**Details**: `/events/{id}` - View event details with all features  

---

### 2. **Sessions (Event Schedule)**
- ✅ Add sessions to events (organizers)
- ✅ Assign speakers to sessions
- ✅ Session timing and location
- ✅ Sessions displayed in "Schedule" section on event page
- ✅ Flexible date/time input validation

**How to Add Session**: On event page, click "Add Session" button in Schedule section  
**Supported Date Formats**: datetime-local, Y-m-d H:i, and other parsable date formats  

---

### 3. **Announcements**
- ✅ Create announcements (organizers only)
- ✅ Mark announcements as important (red highlight)
- ✅ Announcements displayed on event page (up to 3 most recent)
- ✅ "View All" link for full announcement list

**How to Create**: On event page, click "Create" in Announcements section  
**View Announcements**: `/events/{event}/announcements`  

---

### 4. **Event Resources (Files)**
- ✅ Upload files (slides, PDFs, media - max 10MB)
- ✅ Resources display on event page (up to 3 recent)
- ✅ Download resources
- ✅ Add resources to wishlist
- ✅ Organizers can manage resources

**How to Upload**: Click "Upload" in Resources section on event page  
**View All Resources**: Click "View All" or `/events/{event}/resources`  
**File Storage**: `public/storage/event-resources/`  

---

### 5. **Notifications & Reminders**
- ✅ Event reminder notifications (24h and 1h before event)
- ✅ Email and database notifications
- ✅ Notification tracking and logs
- ✅ View notifications at `/notifications`

**How It Works**:
1. Registered attendees receive email reminders before event
2. Reminders sent at: 24 hours and 1 hour before start
3. Check-in required to get certificate after event

**Enable Reminders** (for local testing):
Run: `php artisan events:send-reminders`

**For Production** (add to cron):
```bash
* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1
```

**Windows Task Scheduler**:
```powershell
php C:\xampp\htdocs\nexevent\artisan schedule:run
```

---

### 6. **Certificates**
- ✅ Generate certificates for checked-in attendees
- ✅ Printable certificate format
- ✅ Download certificate as HTML file
- ✅ Certificate number and issue date

**How to Get Certificate**:
1. Register for an event
2. Check-in at the event (organizer marks you present)
3. On event page, click "Get Certificate" button (only shows if checked in)
4. View/print/download certificate

**Requirements**:
- Must be registered for event
- Must be checked in (marked present by organizer)
- Can only generate once per event per user

**View Certificates**: `/certificates/{id}`  
**Download**: Click download link or `/certificates/{id}/download`  

---

### 7. **Event Link Sharing & Promotion**
- ✅ Share button on event page
- ✅ Copy shareable link to clipboard
- ✅ Track shares (database records each share)
- ✅ Display share count on event page
- ✅ Share count increments after copy

**How to Share**:
1. Open event page
2. Click "Share Event" button
3. Link is copied and share is recorded
4. Share count updates on page

**Shareable Link Format**: `http://localhost/nexevent/events/{id}`  
**Share Data Stored**: `event_shares` table with user, IP, user agent  

---

### 8. **Wishlist**
- ✅ Add events to wishlist
- ✅ Add resources to wishlist
- ✅ View wishlist at `/wishlist`
- ✅ Remove from wishlist
- ✅ Wishlist persistence

**How to Use**:
- On event page: Click "Add to Wishlist" button
- On resources page: Click "♥ Save" button on each resource
- View all saved items at `/wishlist`

---

### 9. **User Registrations**
- ✅ Register for events (attendees)
- ✅ Registration confirmation
- ✅ View tickets
- ✅ Cancel registration
- ✅ Capacity management

**How to Register**: Click "Register for This Event" on event page  
**View Ticket**: On event page, click "View Your Ticket"  
**Cancel**: Click "Cancel Registration" on event page  

---

### 10. **Comments & Reviews**
- ✅ Add comments to events
- ✅ Leave reviews with ratings (1-5 stars)
- ✅ View all comments and reviews on event page
- ✅ Delete own comments/reviews

**How to Comment**: Scroll to "Comments" section and post  
**How to Review**: Scroll to "Reviews" section (must be registered attendee)  

---

### 11. **Check-in System** (Organizers)
- ✅ Check in attendees at event
- ✅ Undo check-in
- ✅ Export check-in list to CSV
- ✅ Track attendance

**Access**: `/event/{event}/checkin`  
**Requirements**: Organizer role  

---

### 12. **Speaker Management** (Organizers)
- ✅ Add speakers
- ✅ Assign speakers to sessions
- ✅ View speaker list
- ✅ Edit/delete speakers

**Access**: `/speakers` (organizers only)  

---

## 📱 User Roles & Permissions

### **Organizer**
- ✅ Create events
- ✅ Edit/delete own events
- ✅ Add sessions and announcements
- ✅ Upload resources
- ✅ Check in attendees
- ✅ Manage speakers
- ✅ View event analytics

**Access**: `/organizer/hub`  

### **Attendee**
- ✅ View events
- ✅ Register for events
- ✅ Download resources
- ✅ View ticket
- ✅ Leave comments/reviews
- ✅ Generate certificate (if checked in)
- ✅ View notifications

### **Admin**
- ✅ All organizer & attendee features
- ✅ Admin overview

---

## 🚀 Quick Start for Testing

### 1. **Create an Event** (as Organizer)
```
1. Go to /events/create
2. Fill in event details
3. Set status to "published" (auto-set on create)
4. Click "Create Event"
5. Event appears on /events list
```

### 2. **Add Session**
```
1. On event page, click "Add Session"
2. Fill title, start/end date, location
3. Optionally select speakers
4. Click "Add Session"
```

### 3. **Add Announcement**
```
1. On event page, click "Create" in Announcements
2. Enter title and content
3. Mark as important if needed
4. Click "Create Announcement"
```

### 4. **Upload Resources**
```
1. On event page, click "Upload" in Resources
2. Select file (max 10MB)
3. Add title and description
4. Click "Upload Resource"
```

### 5. **Test Certificate** (as Attendee)
```
1. Register for event (/events/{id} → "Register")
2. As organizer, check in user (/event/{id}/checkin)
3. On event page, click "Get Certificate"
4. View/print/download certificate
```

### 6. **Test Sharing**
```
1. On event page, click "Share Event"
2. Link copied, share count increments
3. Share data recorded in database
```

### 7. **Test Notifications**
```
1. Run: php artisan events:send-reminders
2. Check /notifications for reminders
3. Check database: notifications table
4. Check email (if MAIL configured)
```

---

## 🔧 Database Tables

| Table | Purpose |
|-------|---------|
| `events` | Event details |
| `event_sessions` | Schedule sessions |
| `event_session_speaker` | Session-speaker mapping |
| `announcements` | Event announcements |
| `event_resources` | Uploaded files |
| `event_registrations` | Attendee registrations |
| `event_checkins` | Attendance tracking |
| `certificates` | Generated certificates |
| `event_shares` | Share tracking |
| `event_reminder_logs` | Reminder send history |
| `wishlists` | User wishlists |
| `comments` | Event comments |
| `reviews` | Event reviews |
| `notifications` | User notifications |

---

## 🔐 Key Routes

| Route | Method | Purpose |
|-------|--------|---------|
| `/events` | GET | List all events |
| `/events/create` | GET | Create event form |
| `/events` | POST | Store event |
| `/events/{id}` | GET | View event details |
| `/events/{id}/edit` | GET | Edit event form |
| `/events/{id}` | PATCH | Update event |
| `/events/{id}` | DELETE | Delete event |
| `/events/{id}/share` | POST | Record share |
| `/events/{id}/sessions/create` | GET | Add session form |
| `/events/{id}/announcements/create` | GET | Create announcement |
| `/events/{id}/resources/create` | GET | Upload resource |
| `/events/{id}/certificates/generate` | POST | Generate certificate |
| `/certificates/{id}` | GET | View certificate |
| `/wishlist` | GET | View wishlist |
| `/notifications` | GET | View notifications |

---

## 📝 Validation & Constraints

- **Event Title**: Required, max 255 chars
- **Description**: Required, text
- **Start/End Dates**: ISO datetime format (Y-m-d\TH:i)
- **Location**: Required, max 255 chars
- **Max Attendees**: Positive integer
- **Image URL**: Valid URL format
- **File Upload**: Max 10MB per file
- **Tags**: Comma-separated, auto-created

---

## 🐛 Troubleshooting

### Route Not Found Error
**Solution**: Run `php artisan route:cache`

### Migrations Failed
**Solution**: Run `php artisan migrate --fresh` (caution: deletes data)

### Notifications Not Sending
**Solution**: 
1. Configure `.env` MAIL settings
2. Run `php artisan events:send-reminders` manually
3. Check `event_reminder_logs` table

### Certificate Not Showing
**Solution**: 
1. Ensure user is registered for event
2. Ensure user is checked in
3. Check `event_checkins` table

### Images Not Displaying
**Solution**: Run `php artisan storage:link`

---

## 📞 Support

For issues or feature requests, check:
- Database migrations in `database/migrations/`
- Controllers in `app/Http/Controllers/`
- Views in `resources/views/`
- Models in `app/Models/`

---

**Version**: 1.0  
**Last Updated**: January 2, 2026
