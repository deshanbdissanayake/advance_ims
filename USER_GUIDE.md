# LANMIC INTERNAL REQUISITION MANAGEMENT SYSTEM
## User Guide

---

## Table of Contents
1. [Getting Started](#getting-started)
2. [User Roles](#user-roles)
3. [Dashboard Overview](#dashboard-overview)
4. [Managing Requisitions (Users)](#managing-requisitions-users)
5. [Managing Returns (Users)](#managing-returns-users)
6. [Admin: Managing Users & Permissions](#admin-managing-users--permissions)
7. [Admin: Managing Organization](#admin-managing-organization)
8. [Admin: Approving Requisitions](#admin-approving-requisitions)
9. [Admin: Issuing Items](#admin-issuing-items)
10. [Admin: Processing Returns](#admin-processing-returns)
11. [Admin: Managing Purchase Orders](#admin-managing-purchase-orders)
12. [Reports & Analytics](#reports--analytics)
13. [Troubleshooting & FAQs](#troubleshooting--faqs)

---

## 1. Getting Started

### Accessing the System

1. Open your web browser and navigate to the system URL
2. You will see the login page
3. Enter your email and password
4. Click "Login"

### First Time Login

If this is your first time logging in:
- Your administrator will provide your username (email) and temporary password
- After logging in, click on your name in the top right corner
- Select "Profile" and change your password

### Password Reset

If you forgot your password:
1. Click "Forgot Password?" on the login page
2. Enter your email address
3. Check your email for a password reset link
4. Click the link and set a new password

---

## 2. User Roles

The system has three main user roles:

### User Role
**What you can do:**
- View the dashboard
- Create item requisitions
- View your own requisitions
- Delete pending requisitions
- Create item returns
- View your own returns
- Delete pending returns
- View reports

**What you CANNOT do:**
- Approve requisitions
- Issue items
- Process returns
- Manage users or settings
- Clear purchase orders

### Manager Role
**What you can do (in addition to User permissions):**
- Approve requisitions from users
- Issue items from inventory
- Approve and process returns
- View and clear purchase orders
- Manage departments, sub-departments, and divisions
- Export reports

**What you CANNOT do:**
- Create or modify users
- Assign permissions
- Change system settings

### Admin Role
**What you can do:**
- **Everything** - Full system access
- Manage users, roles, and permissions
- Configure departments and organizational structure
- Approve and issue requisitions
- Process returns
- Manage purchase orders
- Access all reports
- Configure system settings

---

## 3. Dashboard Overview

After logging in, you'll see the dashboard with key information:

### User Dashboard

**Statistics Cards:**
- **My Requisitions**: Total number of your requisitions
  - Pending (awaiting approval)
  - Approved
  - Rejected
- **My Returns**: Total number of your returns
  - Pending (awaiting processing)
  - Cleared (processed)
- **Recent Activity**: Your recent requisitions and returns

**Quick Actions:**
- Create New Requisition
- Create New Return
- View All Requisitions
- View All Returns

### Admin/Manager Dashboard

**Additional Statistics:**
- **Pending Approvals**: Requisitions awaiting approval
- **Items to Issue**: Approved requisitions with items to issue
- **Returns to Process**: Returns awaiting admin processing
- **Purchase Orders**: Items waiting for purchase
- **System Overview**: Total users, departments, items

---

## 4. Managing Requisitions (Users)

### Creating a requisition

Open Requisitions → Create. Choose the department and any sub-department or division. Enter notes as needed. Add item rows with code, name, category, unit, location, quantity, and optional specifications. Use Add Item for more lines or Remove to discard a line. Check Request PO for lines that need a purchase order request. Submit the form for approval.

Pending requisitions can be edited or deleted by their owner. The application no longer checks an external stock system or automatically splits requests based on external availability.

## 5. Managing Returns (Users)

### When to Create a Return

Create a return when:
- You received the wrong item
- You received more than needed
- Item is damaged or defective
- Incorrect data entry in original requisition

### Creating a New Return

**Step-by-Step:**

1. **Navigate to Returns**
   - Click "Returns" in the sidebar
   - Click "Create Return" button

2. **Select Requisition** (Optional but recommended)
   - Choose the requisition you're returning items from
   - This helps track return history
   - If not related to a specific requisition, leave blank

3. **Add Items to Return**

   For each item to return:

   a. **Select Issued Item:**
      - If you selected a requisition, choose from issued items
      - Shows item name, code, issued quantity, and already returned

   b. **Select Return Type:**
      - **Same Condition**: Item is unused, in original condition
      - **Used**: Item has been used or may be damaged

   c. **Enter Return Quantity:**
      - Enter quantity you're returning
      - Cannot exceed: Issued Quantity - Already Returned
      - System shows maximum returnable quantity

   d. **Enter Return Location:**
      - Enter the location code where item should be returned
      - Usually the original issue location

   e. **Add Notes** (Optional):
      - Explain reason for return
      - Describe item condition
      - Any other relevant information

   f. **Click "Add to Return"**
      - Item will be added to your return list

   g. **Repeat** for all items to return

4. **Review Your Return**
   - Check all items in the return list
   - Verify quantities and locations
   - Remove any item if needed

5. **Submit Return**
   - Click "Submit Return"
   - You'll see a confirmation message
   - Return is now pending admin processing

**Important Notes:**
- You can only return items that have been issued to you
- Returns must be approved by admin before items go back to stock
- Admin may split returns into:
  - **GRN** (Goods Return Note): Good items returned to stock
  - **Scrap**: Damaged items written off

### Viewing Your Returns

1. Click "Returns" → "My Returns"
2. You'll see a list with:
   - **Return Date**
   - **Related Requisition** (if any)
   - **Status**: Pending, Cleared
   - **Total Items**
   - **Actions**: View, Delete (if pending)

3. **Filter Returns:**
   - By Status: Pending, Cleared
   - By Date Range
   - Click "Filter" to apply

### Viewing Return Details

1. Click "View" button on any return
2. You'll see:
   - **Return Information:**
     - Date, status
     - Related requisition
     - Returned by (you)

   - **Return Items:**
     - Item name, code
     - Return quantity
     - Return type (Same/Used)
     - Location
     - Your notes
     - **Approval Status**: Pending, Approved, Rejected, Partial
     - Admin notes (if any)

   - **GRN Items** (if processed):
     - Items returned to stock
     - GRN quantity
     - Location
     - Unit price, total price

   - **Scrap Items** (if any):
     - Items written off as damaged
     - Scrap quantity
     - Unit price, total price

**Understanding Approval Status:**
- **Pending**: Awaiting admin processing
- **Approved**: All items returned to stock (GRN)
- **Rejected**: All items scrapped (written off)
- **Partial**: Some items GRN, some items scrapped

### Deleting a Return

**You can only delete PENDING returns.**

1. Go to "My Returns"
2. Find the pending return
3. Click "Delete" button
4. Confirm deletion
5. Return and all its items will be deleted

---

## 6. Admin: Managing Users & Permissions

### Viewing Users

1. Navigate to "Authentication" → "Users"
2. You'll see a list of all users:
   - Name, email
   - Assigned roles
   - Status (Active/Inactive)
   - Actions: View, Edit, Delete, Manage Permissions

### Creating a New User

1. Click "Create User" button
2. Fill in the form:
   - **Name**: Full name
   - **Email**: Must be unique
   - **Password**: Strong password (min 8 characters)
   - **Confirm Password**: Re-enter password
   - **Status**: Active or Inactive
   - **Roles**: Select one or more roles (Admin, Manager, User)
3. Click "Create User"
4. User will receive login credentials

**Auto-Permission Assignment:**
- When you assign a role to a user, all permissions from that role are automatically assigned to the user
- You can modify these permissions later user-by-user

### Editing User Details

1. Find the user in the list
2. Click "Edit" button
3. Modify:
   - Name
   - Email
   - Status
   - Roles
4. Click "Update User"

**Changing User Password:**
1. Edit user
2. Enter new password in "Password" field
3. Leave blank if not changing password
4. Click "Update User"

### Managing User Permissions

This allows you to customize permissions for individual users beyond their role.

**Step-by-Step:**

1. Find the user in the list
2. Click the **Key icon** (🔑) button
3. You'll see the **Permission Assignment** page:

**Understanding the Permission Page:**

- **User Info Section** (Left):
  - User name, email
  - Assigned roles
  - Legend:
    - 🟢 **Green badges**: Permissions from roles (pre-ticked)
    - 🔵 **Blue badges**: Direct permissions

- **Permission Modules** (Right):
  - Organized by module (Dashboard, Users, Requisitions, etc.)
  - Each permission has a checkbox
  - Green checkboxes: From user's role
  - All checkboxes are editable

**Assigning/Removing Permissions:**

1. **To add a permission:**
   - Check the checkbox next to the permission
   - Permission will be added (blue badge)

2. **To remove a permission:**
   - Uncheck the checkbox
   - Even role permissions can be removed for this user

3. **Click "Update Permissions"**
   - Changes are saved
   - User's access will update immediately

**Use Cases:**
- Give a User extra permissions temporarily
- Restrict a Manager from certain approvals
- Create custom permission sets per user

### Managing Roles

1. Navigate to "Authentication" → "Roles"

**Viewing Roles:**
- Lists all roles with description
- Shows permission count for each role

**Creating a Role:**
1. Click "Create Role"
2. Enter:
   - Role Name (e.g., "Warehouse Manager")
   - Description
   - Status (Active)
3. Click "Create Role"
4. Then assign permissions to the role

**Editing Role Permissions:**
1. Click "Edit" on a role
2. Select permissions for this role
3. Organized by module
4. Click "Update Role"

**Deleting a Role:**
- Click "Delete" button
- Confirm deletion
- Users with this role will lose role permissions (but keep direct permissions)

### Managing Permissions

1. Navigate to "Authentication" → "Permissions"

**Viewing Permissions:**
- Lists all permissions organized by module
- Shows permission name and description

**Creating a Permission:**
1. Click "Create Permission"
2. Enter:
   - Permission Name (e.g., "view-inventory")
   - Module (e.g., "inventory")
   - Description
   - Status (Active)
3. Click "Create Permission"

**Note:** Creating new permissions requires updating code to actually enforce them.

---

## 7. Admin: Managing Organization

### Managing Departments

Departments are the top-level organizational units.

**Viewing Departments:**
1. Navigate to "Organization" → "Departments"
2. View list with:
   - Department name
   - Short code
   - Linked sub-departments
   - Status

**Creating a Department:**
1. Click "Create Department"
2. Fill in:
   - **Name**: Full department name
   - **Short Code**: Unique abbreviation (e.g., "IT", "HR")
   - **Description**: What this department does
   - **Sub-Departments**: Select related sub-departments
   - **Status**: Active
3. Click "Create Department"

**Linking Sub-Departments:**
- A department can have multiple sub-departments
- A sub-department can belong to multiple departments
- Select from existing sub-departments when creating/editing

**Editing a Department:**
1. Click "Edit" button
2. Modify details or links
3. Click "Update Department"

**Deleting a Department:**
- Only delete if no requisitions are linked
- Click "Delete" → Confirm

### Managing Sub-Departments

Sub-departments are organizational units within departments.

**Process is similar to Departments:**
1. Navigate to "Organization" → "Sub-Departments"
2. Create, edit, or delete sub-departments
3. Link to:
   - Parent departments
   - Child divisions

### Managing Divisions

Divisions are the lowest-level organizational units.

**Process is similar to Departments:**
1. Navigate to "Organization" → "Divisions"
2. Create, edit, or delete divisions
3. Link to parent sub-departments

**Organizational Hierarchy:**
```
Department
    ├── Sub-Department 1
    │   ├── Division A
    │   └── Division B
    └── Sub-Department 2
        ├── Division C
        └── Division D
```

**Usage in Requisitions:**
- Users must select Department → Sub-Department → Division when creating requisitions
- This helps track usage by organizational unit
- Used in reports for department activity analysis

---

## 8. Admin: Approving Requisitions

### Viewing Pending Requisitions

1. Navigate to "Administration" → "Requisition Approvals"
2. You'll see all requisitions with filters:
   - **Approval Status**: Pending, Approved, Rejected, All
   - **Clear Status**: Pending (items to issue), Cleared (all issued)
   - **Date Range**
   - **Department/Sub-dept/Division**
   - **User** (who created)

**Statistics:**
- Total requisitions
- Pending approval count
- Approved count
- Rejected count

**Requisition List Columns:**
- Requisition Number
- User (who requested)
- Department/Sub-dept/Division
- Date Created
- Approval Status
- Clear Status
- Total Items
- Actions: View, Approve, Reject, Issue Items

### Reviewing a Requisition

1. Click "View" button on a requisition
2. Review:
   - **Requester Information**: Name, email, department
   - **Requisition Details**: Number, date, notes
   - **Items Requested**:
     - Item code, name, category
     - Requested quantity
     - Preferred location
     - Specifications
   - **Current Status**: Approval and clear status
   - **Issue History** (if any): Previously issued items

### Approving a Requisition

**When to approve:**
- Request is legitimate and authorized
- Items are for valid business use
- User is authorized to request these items

**Steps:**
1. Review requisition details thoroughly
2. Click "Approve" button
3. Confirm approval
4. Requisition status changes to "Approved"
5. Items can now be issued

**What happens after approval:**
- User is notified (if notifications enabled)
- Requisition appears in "Items to Issue" list
- You can proceed to issue items immediately

### Rejecting a Requisition

**When to reject:**
- Unauthorized request
- Items not available or discontinued
- Duplicate request
- Incorrect or incomplete information

**Steps:**
1. Click "Reject" button
2. **Enter Rejection Reason** (required)
   - Be clear and specific
   - User will see this reason
3. Confirm rejection
4. Requisition status changes to "Rejected"
5. All items marked as rejected

**What happens after rejection:**
- User is notified with your reason
- User can create a new requisition if needed
- Rejected requisitions cannot be approved again

---

## 9. Admin: Issuing Items

Open an approved requisition and choose Issue Items. Enter each issue quantity, location, unit price, and optional notes. Leave the quantity at zero for lines being skipped. Use Split location to issue the same item from multiple locations.

The combined quantity for an item cannot exceed its remaining requested quantity. Submit to record the issue locally. When all items are fully issued, the requisition is cleared automatically. No GL account selection or external posting is required.

## 10. Admin: Processing Returns

Open a pending return and choose Process Return. For each item, verify the return type, item code, location, and unit price. Enter GRN quantity and scrap quantity; together they must equal the returned quantity.

To reject an item completely, check Reject this item and provide a reason. Submit to save the local GRN, scrap, and approval records. Returns are cleared after every line has been processed. No original issue account or external adjustment is required.

## 11. Admin: Managing Purchase Orders

The requisition create form lets users mark a line as Request PO. Authorized users can view purchase order requests, review item quantities and locations, and clear requests when the purchasing process has been completed. Purchase order tracking is local; purchasing and physical receipt procedures are handled separately.

## 12. Reports & Analytics

The system provides comprehensive reports for tracking requisitions, returns, and inventory usage.

### Accessing Reports

Navigate to "Reports" in the sidebar (Admin/Manager only)

### Available Reports

#### 1. Reports Dashboard

**Path**: Reports → Dashboard

**What it shows:**
- Quick overview of all report categories
- Summary statistics
- Links to detailed reports

**Includes:**
- Total requisitions this month
- Total returns this month
- Total value issued
- Top requested items
- Department activity summary

#### 2. Requisition Summary Report

**Path**: Reports → Requisition Summary

**What it shows:**
- All requisitions with full details
- Filter by date, status, department, user
- Statistics: total, pending, approved, rejected

**Columns:**
- Requisition number
- User
- Department/Sub-dept/Division
- Date
- Status (approval and clear)
- Total items
- Notes

**Use Cases:**
- Monthly requisition review
- Department usage tracking
- User activity monitoring
- Approval rate analysis

**Export:** Excel

#### 3. Item Requisition Report

**Path**: Reports → Item Requisition

**What it shows:**
- All requisitioned items across all requisitions
- Item-level detail
- Top 10 most requested items

**Columns:**
- Item code, name, category
- Requisition number
- Requested quantity
- Location
- Date
- User
- Department

**Filters:**
- Date range
- Item code/name
- Department

**Use Cases:**
- Item demand analysis
- Inventory planning
- Popular items identification
- Stock forecasting

**Export:** Excel

#### 4. Issued Items Report

**Path**: Reports → Issued Items

**What it shows:**
- All items that have been issued
- Financial values (unit price, total)

**Columns:**
- Item code, name, category
- Requisition number
- Issued quantity
- Unit price
- Total price
- Location issued from
- Issued by
- Issue date

**Statistics:**
- Total issues count
- Total quantity issued
- Total value issued

**Filters:**
- Date range
- Item code
- Issued by (admin)
- Location

**Use Cases:**
- Financial tracking
- Cost analysis by department
- Inventory movement tracking
- Audit trail

**Export:** Excel

#### 5. Purchase Order Report

**Path**: Reports → Purchase Orders

**What it shows:**
- All PO items (out-of-stock requisitions)
- Pending and cleared POs
- Grouped by requisition or item

**Columns:**
- Item code, name, category
- Quantity
- Requisition number
- Location
- Status
- Created date
- Cleared date

**Statistics:**
- Total PO items
- Pending count
- Cleared count
- Total quantity on PO

**Filters:**
- Status (pending/cleared)
- Date range
- Item code
- Requisition number

**Use Cases:**
- Purchasing planning
- Stock replenishment tracking
- Backorder monitoring
- Supplier order preparation

**Export:** Excel

#### 6. Returns Summary Report

**Path**: Reports → Returns Summary

**What it shows:**
- All returns with status
- Return counts and trends

**Columns:**
- Return date
- User
- Related requisition
- Items count
- Status
- Processed date

**Statistics:**
- Total returns
- Pending returns
- Cleared returns

**Filters:**
- Date range
- Status
- User
- Requisition number

**Use Cases:**
- Return rate analysis
- Quality issue identification
- User return patterns
- Process efficiency tracking

**Export:** Excel

#### 7. GRN (Goods Return Note) Report

**Path**: Reports → GRN Report

**What it shows:**
- All items successfully returned to stock
- Financial recovery from returns

**Columns:**
- Item code, name, category
- Return date
- GRN quantity
- Unit price
- Total value
- Location
- Processed by

**Statistics:**
- Total GRN items
- Total quantity returned to stock
- Total value recovered

**Top 10:** Most returned items

**Filters:**
- Date range
- Item code
- Location

**Use Cases:**
- Stock replenishment tracking
- Financial recovery analysis
- Return quality assessment
- Inventory reconciliation

**Export:** Excel

#### 8. Scrap Report

**Path**: Reports → Scrap Report

**What it shows:**
- All items written off as damaged/unusable
- Financial losses from scrapping

**Columns:**
- Item code, name, category
- Return date
- Scrap quantity
- Unit price
- Total value (loss)
- Location
- Processed by

**Statistics:**
- Total scrap items
- Total quantity scrapped
- Total value lost

**Top 10:** Most scrapped items

**Filters:**
- Date range
- Item code
- Location

**Use Cases:**
- Loss analysis
- Quality issue identification
- Supplier quality tracking
- Waste reduction planning

**Export:** Excel

#### 9. Department Activity Report

**Path**: Reports → Department Activity

**What it shows:**
- Requisition activity by department
- Usage patterns by organizational unit

**Columns:**
- Department name
- Sub-department
- Division
- Total requisitions
- Pending
- Approved
- Rejected
- Total items requested

**Filters:**
- Date range
- Department
- Sub-department
- Division

**Use Cases:**
- Department usage comparison
- Budget allocation planning
- Activity trends by unit
- Resource distribution analysis

**Export:** Excel

#### 10. User Activity Report

**Path**: Reports → User Activity

**What it shows:**
- Requisition and return activity by user
- User behavior patterns

**Columns:**
- User name, email
- Total requisitions
- Pending requisitions
- Approved requisitions
- Total returns
- Pending returns

**Filters:**
- Date range
- User
- Department

**Use Cases:**
- User usage tracking
- Heavy users identification
- Training needs assessment
- Compliance monitoring

**Export:** Excel

#### 11. Monthly Summary Report

**Path**: Reports → Monthly Summary

**What it shows:**
- Year-wise summary (12 months)
- Trends over time

**Metrics by Month:**
- Total requisitions
- Total returns
- Items issued
- GRN items
- Value issued
- Value recovered

**Display:**
- Table format with months as columns
- Trend graphs (if available)
- Year-over-year comparison

**Filters:**
- Year

**Use Cases:**
- Annual reporting
- Trend analysis
- Budget planning
- Performance metrics

**Export:** Excel

### Exporting Reports

All reports can be exported to Excel:

1. Apply your filters
2. Click "Export to Excel" button
3. File will download with:
   - Report name in filename
   - Date range in filename
   - All filtered data
   - Formatted columns
   - Totals/summaries

**Excel File Naming:**
- Format: `ReportName_StartDate_EndDate.xlsx`
- Example: `RequisitionSummary_2024-01-01_2024-01-31.xlsx`

### Report Best Practices

**Filters:**
- Always use date ranges for large datasets
- Apply specific filters for focused analysis
- Export filtered data for sharing

**Frequency:**
- Daily: Pending approvals, items to issue
- Weekly: Department activity, user activity
- Monthly: All financial reports, monthly summary
- Quarterly: Trend analysis, budget reviews
- Yearly: Annual summary, year-over-year comparison

**Data Analysis:**
- Compare month-over-month trends
- Identify top items for stock planning
- Monitor scrap rates for quality issues
- Track department usage for budgets
- Review user activity for compliance

---

## 13. Troubleshooting & FAQs

### Cannot log in

Check your email and password. Ask an administrator to reset the account if needed.

### Cannot see an action

Ask an administrator to review your assigned permissions and account status.

### Issue quantity rejected

Check the quantity already issued and add together all location lines in the current submission. The total cannot exceed the remaining requested quantity.

### Return processing rejected

Confirm that the return is still pending, that GRN plus scrap equals the returned quantity, and that rejected items have a reason.

### Item or location is missing

Enter the item and location manually. Return creation suggests locations already recorded locally and also accepts a location code. There is no external catalogue refresh step.
