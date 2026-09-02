# Career Pathfinder — Feature List

This document lists all the features for the Career Pathfinder platform. Features 16-20 have been completed and added to detail the full system capabilities.

---

## Core Features (1-15)

### 1. User Profile Management
Users build and update a detailed profile covering academic background, skills, work experience, interests, language proficiency, and career goals — the foundation every other feature builds on.

### 2. CV Parser
Upload an existing CV and let the system automatically extract education history, skills, certifications, and work experience to populate the profile instantly — cutting onboarding time significantly.

### 3. AI Profile Analyzer
Analyzes the user's profile against hundreds of real opportunity requirements, then highlights missing qualifications, certifications, or experiences that would open the door to better matches.

### 4. Personalized Dashboard
A central home screen showing top recommended opportunities, upcoming deadlines with countdowns, recent application activity, profile completion status, and quick-action shortcuts.

### 5. Career Roadmap Generator
Based on a user's stated career goal, the system generates a step-by-step path recommending which courses, internships, competitions, and scholarships to pursue — and in what order.

### 6. Opportunity Aggregation System
Continuously collects and categorizes scholarships, internships, jobs, fellowships, grants, competitions, and training programs from verified sources worldwide into one unified, searchable database.

### 7. Smart Recommendation Engine
Goes beyond keyword search — uses profile data including academic level, nationality, field of study, skills, and career goals to rank and surface the most relevant opportunities for each user individually.

### 8. Advanced Search and Filtering
Multi-layered filters let users narrow results by country, funding amount, degree level, field, deadline range, remote or on-site, organization type, and eligibility criteria — all combinable in a single search.

### 9. Eligibility Checker
Automatically cross-references each opportunity's requirements against the user's saved profile — flagging whether they qualify, partially qualify, or fall short, so they never waste time on a dead end.

### 10. Geo-Map Explorer
An interactive world map view where users can browse opportunities by country or region — especially useful for those targeting study-abroad programs, location-specific grants, or regional internships.

### 11. Bookmark and Collections
Save any opportunity into named personal folders — like Scholarships, Dream Universities, or Summer Internships — and organize them by priority, status, or deadline for easy access later.

### 12. Application Tracker
A Kanban-style board where every application moves through stages — Interested, Applied, Under Review, Interview, and Awarded or Rejected — giving users a live picture of their entire pipeline at a glance.

### 13. Document Vault with Version History
Store all application documents — resumes, SOPs, recommendation letters, transcripts, and certificates — in one secure place, with the ability to track edits and revert to earlier drafts of essays over time.

### 14. Application Progress Assistant
Before submitting, it shows a completion checklist — missing documents, unfilled fields, and an overall percentage — so users never send an incomplete application without realizing it.

### 15. Deadline Buffer Planner
Once a user bookmarks an opportunity, the system automatically back-schedules sub-tasks with built-in buffer time — such as requesting a recommendation letter three weeks early or ordering a transcript two weeks ahead of deadline.

---

## Newly Completed Features (16-20)

### 16. Opportunity Intelligence Reports
Crowdsourced, anonymized data from past applicants — showing estimated acceptance rates, average GPA of awardees, common essay prompts, and interview experiences. Users unlock the full report by contributing their own outcome after applying.
* **Database Table:** `reports` (linked to `opportunities`)

### 17. Success Stories and Peer Reviews
Accepted applicants share detailed write-ups of their journey — what worked, what they wish they knew, and advice for future applicants — turning awardee experiences into a permanent, searchable knowledge base on each opportunity's page.
* **Database Table:** `success_stories` (linked to `opportunities` and `users`)

### 18. Notification and Alert System
Configurable alerts delivered by email or in-app — notifying users of new opportunities matching their profile, deadlines approaching for bookmarked listings, and any changes or updates to opportunities they are tracking.
* **Database Table:** `notifications` (linked to `users`)

### 19. Admin Opportunity Management
A backend dashboard for admins to add, edit, verify, and remove listings, approve user-submitted opportunities, moderate community content, and handle crowdsourced correction flags when users report outdated or incorrect listing data.
* **Database Access:** Restrictive access based on `users.role = 'admin'` to manage `opportunities` and `geo_regions`.

### 20. Analytics and Reporting
Platform-wide statistics on application volumes, most popular opportunities, user engagement trends, profile completion rates, and overall success rates — used by admins to improve the platform and surface insights to users about their own activity.
* **Database Table:** `analytics_reports` (linked to `users` as admins)
