import os
import re
import requests
from git import Repo
from git.exc import GitCommandError

# Configurazioni
LARAVEL_API_TOKEN = os.getenv("LARAVEL_API_TOKEN")
LARAVEL_API_URL = os.getenv("LARAVEL_API_ENTRY")
BRANCH_NAME = os.getenv("CI_MERGE_REQUEST_SOURCE_BRANCH_NAME")  # Nome del branch della pull request
headers = {
    "Authorization": f"Bearer {LARAVEL_API_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json"
}

print(f"LARAVEL_API_URL: {LARAVEL_API_URL}")  # Stampa l'URL per il debug

if LARAVEL_API_URL is None or LARAVEL_API_URL == "":
    print("L'URL dell'API non è stato impostato correttamente.")
    exit(1)  # Esci se l'URL è mancante

# Inizializza la repo e i commit della pull request
repo = Repo(".")
try:
    commits = list(repo.iter_commits(BRANCH_NAME))
except GitCommandError as e:
    print(f"Errore nell'accesso ai commit: {e}")
    commits = []

# Pattern per rilevare i tag nei file della pull request con un delimitatore finale
tag_pattern = re.compile(r"(SWR|TEST|HAZ)::([^:]+)::([^:]+)::([^:]+)::END")
tags_data = {'SWR': [], 'TEST': [], 'HAZ': []}

# Estrazione delle informazioni della pull request
pull_request_data = {
    "id": os.getenv("CI_MERGE_REQUEST_IID"),
    "title": os.getenv("CI_MERGE_REQUEST_TITLE"),
    "description": os.getenv("CI_MERGE_REQUEST_DESCRIPTION"),
    "state": os.getenv("CI_MERGE_REQUEST_STATE")
}

# Cerca i tag nei file della pull request
for commit in commits:
    for file in commit.stats.files.keys():
        try:
            with open(file, 'r', encoding='utf-8') as f:
                content = f.read()
                matches = tag_pattern.findall(content)
                for match in matches:
                    tag_type, name, description, req_type = match
                    tags_data[tag_type].append({
                        "name": name,
                        "description": description,
                        "type": req_type,
                        "file_path": file
                    })
        except FileNotFoundError:
            print(f"File {file} non trovato, probabilmente eliminato o rinominato.")

# Prepara i dati da inviare a Laravel
data_to_send = {
    "pull_request": pull_request_data,
    "tags": tags_data
}

# Invio dei dati a Laravel
response = requests.post(LARAVEL_API_URL, json=data_to_send, headers=headers)


if response.status_code == 200:
    # Processa la risposta JSON
    updated_data = response.json()

    # Itera attraverso i tag restituiti nella risposta
    for tag_type, tag_list in updated_data.items():
        for tag in tag_list:
            progressive_id = tag['progressive_id']
            file_path = tag['file_path']

            # Trova il file e sostituisci i vecchi tag con il nuovo progressive_id
            try:
                with open(file_path, 'r', encoding='utf-8') as file:
                    content = file.read()

                # Crea il nuovo tag con il progressive_id
                new_tag = f"{progressive_id}::{tag['name']}::{tag['description']}::{tag['type']}::END"
                
                # Sostituisci tutti i vecchi tag con il nuovo formato nel contenuto del file
                updated_content = re.sub(rf"{tag_type}::{tag['name']}::{tag['description']}::{tag['type']}::END", new_tag, content)

                # Scrivi il contenuto aggiornato nel file
                with open(file_path, 'w', encoding='utf-8') as file:
                    file.write(updated_content)

            except FileNotFoundError:
                print(f"File {file_path} non trovato, probabilmente eliminato o rinominato.")

else:
    print(f"Errore: {response.status_code}")
    print(response.json())

