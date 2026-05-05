# Pour creer une nouvelle utilisateur

**Url:** `POST /utilisateurs`

**Header:** `Content-Type: application/json`

**Authorization:** `eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJ5b3VyLWFwcCIsImF1ZCI6InlvdXItY2xpZW50IiwiaWF0IjoxNzczMjk4MTg2LjE2NjQ4OSwiZXhwIjoxNzczMzAxNzg2LjE2NjQ4OSwiZW1haWwiOiJhZG1pbkBnbWFpbC5jb20iLCJub20iOiJBZG1pbiIsInByZW5vbSI6IkFkbWluIiwiYWRyZXNzZSI6IkFua2F0c28gLCBwb3J0ZSAxMDQiLCJpZCI6MSwicm9sZSI6IkFkbWluIn0.qaMEC_5W3hgEU5fnavlRuzfZFViP22dZ-CPppZRvDjE`

**Role:**`Admin`

**Body:**

```json
{
  "email": "jean.dupont@example.com",
  "mdp": "MotDePasse123",
  "nom": "Dupont",
  "prenom": "Jean",
  "adresse": "12 rue de la République, 75001 Paris",
  "idRole": 2
}
```
**Response:**
```json
{
    "status": "success",
    "data": {
        "email": "jean.dupont@example.com",
        "nom": "Dupont",
        "prenom": "Jean",
        "adresse": "12 rue de la République, 75001 Paris",
        "id": 1,
        "role": "Utilisateur"
    }
}
```
# Pour avoir utilisateurs

**Url:** `GET /utilisateurs`

**Header:** `Content-Type: application/json`

**Authorization:** `eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJ5b3VyLWFwcCIsImF1ZCI6InlvdXItY2xpZW50IiwiaWF0IjoxNzczMjk4MTg2LjE2NjQ4OSwiZXhwIjoxNzczMzAxNzg2LjE2NjQ4OSwiZW1haWwiOiJhZG1pbkBnbWFpbC5jb20iLCJub20iOiJBZG1pbiIsInByZW5vbSI6IkFkbWluIiwiYWRyZXNzZSI6IkFua2F0c28gLCBwb3J0ZSAxMDQiLCJpZCI6MSwicm9sZSI6IkFkbWluIn0.qaMEC_5W3hgEU5fnavlRuzfZFViP22dZ-CPppZRvDjE`

**Role:**`Admin`

**Response:**
```json
{
    "status": "success",
    "data": [
        {
            "email": "admin@gmail.com",
            "nom": "Admin",
            "prenom": "Admin",
            "adresse": "Ankatso , porte 104",
            "id": 1,
            "role": "Admin"
        }
    ]
}
```


# Pour modifier un utilisateur

**Url:** `PUT /utilisateurs/{id}`

**Header:** `Content-Type: application/json`

**Authorization:** `eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJ5b3VyLWFwcCIsImF1ZCI6InlvdXItY2xpZW50IiwiaWF0IjoxNzczMjk4MTg2LjE2NjQ4OSwiZXhwIjoxNzczMzAxNzg2LjE2NjQ4OSwiZW1haWwiOiJhZG1pbkBnbWFpbC5jb20iLCJub20iOiJBZG1pbiIsInByZW5vbSI6IkFkbWluIiwiYWRyZXNzZSI6IkFua2F0c28gLCBwb3J0ZSAxMDQiLCJpZCI6MSwicm9sZSI6IkFkbWluIn0.qaMEC_5W3hgEU5fnavlRuzfZFViP22dZ-CPppZRvDjE`

**Role:**`Admin`

**Body:**

```json
{
  "email": "admin@gmail.com",
  "mdp": "adminadmin",
  "nom": "Admin",
  "prenom": "Admin",
  "adresse": "Ankatso , porte 104",
  "idRole": 1
}
```
**Response:**
```json
{
    "status": "success",
    "data": {
        "email": "admin@gmail.com",
        "nom": "Admin",
        "prenom": "Admin",
        "adresse": "Ankatso , porte 104",
        "id": 1,
        "role": "Utilisateur"
    }
}
```

# Pour se loger

**Url:** `POST /login`

**Header:** `Content-Type: application/json`

**Body:**

```json
{
  "email": "admin@gmail.com",
  "mdp": "adminadmin",
}
```
**Response:**
```json
{
    "status": "success",
    "data": {
        "membre": {
            "email": "admin@gmail.com",
            "nom": "Admin",
            "prenom": "Admin",
            "adresse": "Ankatso , porte 104",
            "id": 1,
            "role": "Utilisateur"
        },
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJ5b3VyLWFwcCIsImF1ZCI6InlvdXItY2xpZW50IiwiaWF0IjoxNzczMjk4MTg2LjE2NjQ4OSwiZXhwIjoxNzczMzAxNzg2LjE2NjQ4OSwiZW1haWwiOiJhZG1pbkBnbWFpbC5jb20iLCJub20iOiJBZG1pbiIsInByZW5vbSI6IkFkbWluIiwiYWRyZXNzZSI6IkFua2F0c28gLCBwb3J0ZSAxMDQiLCJpZCI6MSwicm9sZSI6IkFkbWluIn0.qaMEC_5W3hgEU5fnavlRuzfZFViP22dZ-CPppZRvDjE"
    }
}
```

# Pour se inserer une etudiants

**Url:** `POST /etudiants`

**Header:** `Content-Type: application/json`

**Body:**

```json
{
    "name":"Randria",
    "prenom":"Dode",
    "dateNaissance":"2004-03-22",
    "idSexe": 1,
    "contact": "034 08 608 88"
}
```
**Response:**
```json
{
    "status": "success",
    "data": {
         "prenom": "Dode",
            "dateNaissance": "2004-03-22 00:00:00",
            "name": "RANDRIA",
            "id": 1
    }
}
```


# Pour avoir tous les etudiants

**Url:** `GET /etudiants`

**Header:** `Content-Type: application/json`

**Authorization:** `eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJ5b3VyLWFwcCIsImF1ZCI6InlvdXItY2xpZW50IiwiaWF0IjoxNzczMjk4MTg2LjE2NjQ4OSwiZXhwIjoxNzczMzAxNzg2LjE2NjQ4OSwiZW1haWwiOiJhZG1pbkBnbWFpbC5jb20iLCJub20iOiJBZG1pbiIsInByZW5vbSI6IkFkbWluIiwiYWRyZXNzZSI6IkFua2F0c28gLCBwb3J0ZSAxMDQiLCJpZCI6MSwicm9sZSI6IkFkbWluIn0.qaMEC_5W3hgEU5fnavlRuzfZFViP22dZ-CPppZRvDjE`

**Role:**`Admin`

**Response:**
```json
{
    "status": "success",
    "data": [
        {
            "prenom": "Dode",
            "dateNaissance": "2004-03-22 00:00:00",
            "name": "RANDRIA",
            "id": 1
        }
    ]
}
```

# Pour voir le detail de l' etudiants

**Url:** `GET /etudiants/1`

**Header:** `Content-Type: application/json`

**Authorization:** `eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJ5b3VyLWFwcCIsImF1ZCI6InlvdXItY2xpZW50IiwiaWF0IjoxNzczMjk4MTg2LjE2NjQ4OSwiZXhwIjoxNzczMzAxNzg2LjE2NjQ4OSwiZW1haWwiOiJhZG1pbkBnbWFpbC5jb20iLCJub20iOiJBZG1pbiIsInByZW5vbSI6IkFkbWluIiwiYWRyZXNzZSI6IkFua2F0c28gLCBwb3J0ZSAxMDQiLCJpZCI6MSwicm9sZSI6IkFkbWluIn0.qaMEC_5W3hgEU5fnavlRuzfZFViP22dZ-CPppZRvDjE`

**Role:**`Admin`

**Response:**
```json
{
    "status": "success",
    "data": {
        "etudiant": {
            "prenom": "Dode",
            "dateNaissance": "2004-03-22 00:00:00",
            "name": "RANDRIA",
            "id": 1
        },
        "propos": {
            "pere": null,
            "mere": null,
            "contact": "034 08 608 88",
            "id": 1
        },
        "sexe": {
            "name": "Masculin",
            "id": 1
        },
        "ceintures": []
    }
}
```