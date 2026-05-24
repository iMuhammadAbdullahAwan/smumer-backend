# Smumer Backend API Documentation

This API is built using CodeIgniter 4 and provides RESTful endpoints to manage the app's backend.

Base URL: `http://localhost:8080/api/`

## Content-Type
All API endpoints expect and return `application/json`.
Ensure you send the header:
`Content-Type: application/json`

---

## 1. Users

### GET `/users`
Returns a list of all users.

### GET `/users/{id}`
Returns a specific user by ID.

### POST `/users`
Create a new user.
**Payload:**
```json
{
  "id": "optional-firebase-uid-or-uuid",
  "email": "user@example.com",
  "display_name": "John Doe"
}
```

### PUT `/users/{id}`
Update an existing user.
**Payload:**
```json
{
  "display_name": "Jane Doe"
}
```

### DELETE `/users/{id}`
Deletes the user.

---

## 2. Monitored Areas

### GET `/areas?user_id={userId}`
Returns a list of all monitored areas. Optionally filter by `user_id`.

### GET `/areas/{id}`
Returns a specific area by ID.

### POST `/areas`
Create a new monitored area.
**Payload:**
```json
{
  "id": "uuid-here",
  "user_id": "user-uuid-here",
  "name": "Farm 1",
  "lat": 34.0522,
  "lng": -118.2437,
  "bounds": [ [34.1, -118.1], [34.0, -118.3] ],
  "status": "active"
}
```

### PUT `/areas/{id}`
Update an existing area (e.g. pause/resume).
**Payload:**
```json
{
  "status": "paused"
}
```

### DELETE `/areas/{id}`
Deletes an area.

---

## 3. Analyses

### GET `/analyses?user_id={userId}`
Returns a list of all analyses. Optionally filter by `user_id`.

### GET `/analyses/{id}`
Returns a specific analysis and its associated time series data.

### POST `/analyses`
Create a new analysis.
**Payload:**
```json
{
  "id": "uuid-here",
  "user_id": "user-uuid",
  "area_id": "optional-area-uuid",
  "area_name": "Scanned Area",
  "bounds": [ [34.1, -118.1], [34.0, -118.3] ],
  "saved_by_user": true,
  "gee_source": "Landsat",
  "ai_summary": "High risk detected",
  "ai_risk_level": "High",
  "ai_causes": ["Drought", "Pests"],
  "ai_recommendations": ["Irrigate immediately", "Apply pesticide"],
  "time_series": [
    { "year": 2022, "cover": 85.5, "ndvi": 0.65 },
    { "year": 2023, "cover": 60.2, "ndvi": 0.40 }
  ]
}
```

### DELETE `/analyses/{id}`
Delete a specific analysis.

---

## 4. Monitoring History

### GET `/history?area_id={areaId}&user_id={userId}`
Returns a list of monitoring history logs, filterable by area or user.

### GET `/history/{id}`
Returns a specific history log.

### POST `/history`
Create a new history record.
**Payload:**
```json
{
  "id": "uuid-here",
  "area_id": "area-uuid",
  "user_id": "user-uuid",
  "date": "2026-05-24 10:00:00",
  "cover": 75.0,
  "ndvi": 0.55,
  "summary": "Stable",
  "risk_level": "Low",
  "recommendations": ["Continue current irrigation schedule"]
}
```
