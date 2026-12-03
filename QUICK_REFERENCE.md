# NexEvent Quick Reference Card - Organizer Features

## 🚀 Getting Started

### 1. Login
- Go to login page
- Enter email and password
- Click "Sign In"

### 2. Access Organizer Hub
- Click "Organizer Workspace" in sidebar
- You'll see your organizer dashboard

### 3. Navigate Features
```
Organizer Hub
├── 📅 Events
│   ├── [Create New Event]
│   └── [View All Events]
├── 👥 Speakers
│   ├── [Add Speaker]
│   └── [View All Speakers]
└── 📊 Analytics
    └── [View Analytics]
```

---

## 📝 Create Event

### Quick Steps
1. Click **"Create New Event"** in organizer hub
2. Fill in required fields:
   - Title
   - Description
   - Start date & time
   - End date & time
   - Location
   - Visibility
3. Click **"Create Event"**

### Optional Fields
- Category (seminar, workshop, conference, etc.)
- Image URL
- Max attendees
- Tags (comma-separated)

### Visibility Options
- **Public**: Everyone can see
- **Private**: Only registered attendees
- **Invite-Only**: Requires invite code (auto-generated)

---

## 👥 Manage Speakers

### Create Speaker
1. Click **"Add Speaker"** in organizer hub
2. Fill in speaker details:
   - Name (required)
   - Job Title
   - Company
   - Biography
   - Photo URL
3. Click **"Add Speaker"**

### View Speakers
1. Click **"View All Speakers"**
2. Browse speaker profiles in grid
3. See photos, titles, companies

### Edit Speaker
1. Click speaker card
2. Click **"Edit"** button
3. Update information
4. Click **"Update Speaker"**

### Delete Speaker
1. Click speaker card
2. Click **"Delete"** button
3. Confirm deletion

---

## 📊 Key Routes

| Action | URL | Description |
|--------|-----|-------------|
| Organizer Hub | `/organizer/hub` | Main dashboard |
| Create Event | `/events/create` | Event form |
| View Events | `/events` | Event list |
| Edit Event | `/events/{id}/edit` | Event edit form |
| Speaker List | `/speakers` | All speakers |
| Add Speaker | `/speakers/create` | Speaker form |
| Edit Speaker | `/speakers/{id}/edit` | Speaker edit form |
| Analytics | `/analytics` | Dashboard metrics |
| Check-in | `/event/{id}/checkin` | Attendee check-in |

---

## 🔑 Required User Role

```
user.role = 'organizer'
```

If you can't access organizer features:
1. Check your account role in database
2. Role must be exactly: `'organizer'`
3. Log out and log back in

---

## ✅ Validation Rules

### Event Fields
```
Title:          Required, max 255 chars
Description:    Required, any length
Start Date:     Required, format YYYY-MM-DD HH:MM
End Date:       Required, must be after start date
Location:       Required, max 255 chars
Category:       Optional, predefined options
Visibility:     Required, must be public/private/invite_only
Image URL:      Optional, valid URL format
Max Attendees:  Optional, positive integer
Tags:           Optional, comma-separated strings
```

### Speaker Fields
```
Name:       Required, max 255 chars
Title:      Optional, max 255 chars
Company:    Optional, max 255 chars
Bio:        Optional, any length
Photo URL:  Optional, valid URL format
```

---

## 🎨 UI Elements

### Buttons
```
[Primary Button]      - Main action (create, save)
[Secondary Button]    - Alternative action (cancel)
[Danger Button]       - Destructive action (delete)
```

### Colors
```
🔵 Blue       - Information, links
🟣 Purple     - Speakers, secondary
🟢 Green      - Success, analytics
🔴 Red        - Errors, delete
⚪ Gray       - Neutral, disabled
```

### Icons
```
📅 Calendar   - Events
👥 People     - Speakers
📊 Chart      - Analytics
➕ Plus       - Add/Create
✏️ Pencil     - Edit
🗑️ Trash      - Delete
💾 Save       - Confirm
```

---

## 🐛 Common Issues & Quick Fixes

### Can't see create event button?
```
Solution: Check your role is 'organizer'
1. Log out
2. Log back in
3. Clear browser cache (Ctrl+Shift+Del)
```

### Form won't submit?
```
Solution: Check validation errors
1. Look for red error messages
2. Fill all required fields (marked with *)
3. Check date format (YYYY-MM-DD HH:MM)
```

### Speaker list is empty?
```
Solution: Create a speaker first
1. Click "Add Speaker"
2. Fill in name (required)
3. Click "Add Speaker"
4. Go back to speaker list
```

### Can't edit event?
```
Solution: Check authorization
1. Only you can edit your events
2. Or admin can edit any event
3. Check you're logged in as creator
```

### Database connection error?
```
Solution: Check database status
1. Verify MySQL is running
2. Check credentials in .env file
3. Try php artisan tinker to test
```

---

## 📱 Mobile Optimization

The interface is fully responsive:
- **Mobile** (< 768px): Single column layout
- **Tablet** (768px - 1024px): 2 column layout
- **Desktop** (> 1024px): 3 column layout

All buttons and forms work on touch devices.

---

## 🔐 Security Notes

✅ All forms have CSRF protection
✅ Passwords are hashed
✅ Authorization is role-based
✅ Only you can edit your events/speakers
✅ Database queries are protected from SQL injection
✅ User input is validated and escaped

**Never share your login credentials**

---

## 📞 Help & Support

### For Technical Issues
1. Check `TROUBLESHOOTING.md`
2. Review error logs in `storage/logs/laravel.log`
3. Contact development team

### For Feature Questions
1. Read `ORGANIZER_FEATURES_GUIDE.md`
2. Check this quick reference
3. Review UI/UX guide for screenshots

### For Database Issues
1. Check database connection
2. Run migrations: `php artisan migrate`
3. Verify tables exist

---

## 📚 Documentation Files

```
Quick Help Files:
├── COMPLETION_REPORT.md           - Overview of changes
├── ORGANIZER_FEATURES_GUIDE.md    - User guide
├── IMPLEMENTATION_SUMMARY.md      - Technical details
├── TROUBLESHOOTING.md             - Common problems
├── UI_UX_IMPROVEMENTS.md          - Visual improvements
└── QUICK_REFERENCE.md             - This file!
```

---

## ⚡ Pro Tips

### Create Multiple Events Fast
1. Create first event
2. Use "Edit" to duplicate settings
3. Change title and dates
4. Create new event

### Organize Speakers by Company
1. Add company name to each speaker
2. Use company field for filtering
3. Easier to find related speakers

### Tag Events Well
1. Use specific, searchable tags
2. Use consistent tag naming
3. Helps attendees find events

### Set Proper Visibility
- **Public**: Promote events widely
- **Private**: For internal/registered only
- **Invite-Only**: For exclusive events

---

## ✨ What's New

### Recent Improvements (v1.0)
- ✅ Beautiful organizer dashboard
- ✅ Grid-based speaker management
- ✅ Enhanced form styling
- ✅ Mobile-responsive design
- ✅ Comprehensive documentation
- ✅ Better error messages
- ✅ Success notifications
- ✅ Accessibility improvements

---

## 🎯 Next Steps

1. **Log in** to your organizer account
2. **Visit** Organizer Hub (`/organizer/hub`)
3. **Create** your first event
4. **Add** some speakers
5. **View** your speakers list
6. **Manage** events and speakers as needed

---

## 📖 Quick Links

- [Full Guide →](./ORGANIZER_FEATURES_GUIDE.md)
- [Troubleshooting →](./TROUBLESHOOTING.md)
- [Technical Details →](./IMPLEMENTATION_SUMMARY.md)
- [UI Guide →](./UI_UX_IMPROVEMENTS.md)

---

**Version**: 1.0
**Last Updated**: January 2, 2026
**Status**: ✅ Ready to Use

Happy event organizing! 🎉
