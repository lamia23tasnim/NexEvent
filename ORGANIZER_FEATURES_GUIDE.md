# Organizer Features Guide - NexEvent

## Overview
This guide explains all the features and improvements made to enable organizers to create events and manage speakers in the NexEvent platform.

---

## ✅ Features Now Available for Organizers

### 1. **Event Creation & Management**
- **Create Events**: Navigate to `Organizer Hub` → `Create New Event`
- **Required Fields**:
  - Event Title
  - Description
  - Start Date & Time
  - End Date & Time (must be after start date)
  - Location
  - Visibility (Public, Private, or Invite-Only)

- **Optional Fields**:
  - Category (Seminar, Workshop, Conference, etc.)
  - Image URL
  - Max Attendees/Capacity
  - Tags (comma-separated)

- **Event Status**: New events are created as "Draft" status
- **Edit/Delete**: You can edit or delete your created events anytime

### 2. **Speaker Management**
- **Add Speakers**: Navigate to `Organizer Hub` → `Add Speaker`
- **Speaker Fields**:
  - Name (required)
  - Job Title
  - Company
  - Biography
  - Photo URL

- **View All Speakers**: See all speakers in a beautiful grid layout
- **Edit Speaker**: Update speaker information at any time
- **Delete Speaker**: Remove speakers from your system

### 3. **Event Visibility Options**
- **Public**: Visible to everyone on the platform
- **Private**: Only visible to registered attendees and you
- **Invite-Only**: Requires an invite code to access (code auto-generated)

### 4. **Analytics & Tracking**
- **Analytics Dashboard**: View event metrics and registrations
- **Check-in Management**: Track attendee check-ins on-site
- **Registration Tracking**: Monitor registrations in real-time
- **Export Features**: Export attendee lists to CSV for on-site management

### 5. **Event Resources**
- **Upload Materials**: Add event resources and materials for attendees
- **Sessions Management**: Create and manage event sessions/schedule
- **Announcements**: Send announcements to registered attendees
- **Group Chat**: Communicate with attendees through event messages

---

## 🚀 Quick Start Guide

### Step 1: Access Organizer Hub
1. Log in to your account
2. Click on "Organizer Workspace" in the sidebar
3. You'll see the Organizer Hub with quick action cards

### Step 2: Create Your First Event
1. Click **"Create New Event"** button
2. Fill in all required fields
3. Select event visibility
4. Click **"Create Event"**
5. Your event is now created (status: Draft)

### Step 3: Add Speakers
1. From Organizer Hub, click **"Add Speaker"**
2. Fill in speaker details:
   - Name (required)
   - Title, Company, Bio, Photo
3. Click **"Add Speaker"**
4. View all speakers in the speakers list with their profiles

### Step 4: Manage Your Events
1. Go to **"View All Events"**
2. Click on an event to view details
3. Edit event settings using **"Edit"** button
4. Delete events using **"Delete"** option

---

## 📋 Available Routes (Organizer Access)

### Event Management
- `GET /events/create` - Create event form
- `POST /events` - Store new event
- `GET /events/{event}/edit` - Edit event form
- `PATCH /events/{event}` - Update event
- `DELETE /events/{event}` - Delete event

### Speaker Management
- `GET /speakers` - View all speakers
- `GET /speakers/create` - Add speaker form
- `POST /speakers` - Store new speaker
- `GET /speakers/{speaker}/edit` - Edit speaker form
- `PATCH /speakers/{speaker}` - Update speaker
- `DELETE /speakers/{speaker}` - Delete speaker

### Event Operations
- `GET /event/{event}/checkin` - Check-in attendees
- `GET /events/{event}/announcements` - Manage announcements
- `GET /events/{event}/resources` - Manage resources
- `GET /events/{event}/sessions` - Manage sessions
- `GET /events/{event}/messages` - Group chat

### Analytics
- `GET /analytics` - View analytics dashboard

---

## 🔐 Authorization & Security

### Role-Based Access
- **Organizer Role**: Full access to create and manage events/speakers
- **Admin Role**: Can also manage organizer content
- **Attendee Role**: Can only register and view public events

### Middleware Protection
- Routes are protected by `role:organizer` middleware
- Only organizers can create/edit/delete events
- Unauthorized access returns 403 error

---

## 📝 Database Schema

### Events Table
```
- id (PK)
- organizer_id (FK to users)
- title
- description
- start_date (datetime)
- end_date (datetime)
- location
- category
- capacity / max_attendees
- image_url
- status (draft/published/ongoing/completed/cancelled)
- visibility (public/private/invite_only)
- invite_code
- timestamps
```

### Speakers Table
```
- id (PK)
- name
- title
- company
- bio
- photo_url
- timestamps
```

---

## ✨ UI/UX Improvements Made

### Organizer Hub
- ✅ Redesigned with card-based layout
- ✅ Quick action buttons for common tasks
- ✅ Features overview section
- ✅ Easy navigation to all organizer tools

### Speaker Management
- ✅ Beautiful grid layout for speaker profiles
- ✅ Speaker photo display
- ✅ Quick edit/delete buttons
- ✅ Empty state guidance

### Event Creation Form
- ✅ Better field organization
- ✅ Clear validation messages
- ✅ Helpful placeholders
- ✅ Category and visibility explanations

---

## 🐛 Troubleshooting

### Can't see "Create Event" button?
- ✓ Check your user role (must be 'organizer')
- ✓ Log out and log back in
- ✓ Check database for correct role assignment

### Speakers not showing?
- ✓ Ensure you've created speakers first
- ✓ Check browser cache
- ✓ Verify database has speakers table

### Can't edit event?
- ✓ Only organizers can edit their own events
- ✓ Admins can edit any event
- ✓ Check you're logged in as the event creator

---

## 📞 Support

For issues or feature requests, contact the development team.

---

**Last Updated**: January 2, 2026
**Version**: 1.0
**Status**: ✅ Production Ready
