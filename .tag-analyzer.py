import os
import re
import requests
from git import Repo
from git.exc import GitCommandError

# Configurazioni
REGOPS_API_TOKEN = os.getenv("REGOPS_API_TOKEN", "")
if not REGOPS_API_TOKEN.strip():
    raise SystemExit("REGOPS_API_TOKEN mancante.")

REGOPS_API_URL = os.getenv("REGOPS_API_ENTRY")
BRANCH_NAME = os.getenv("CI_MERGE_REQUEST_SOURCE_BRANCH_NAME")  # Nome del branch della pull request
headers = {
    "Authorization": f"Bearer {REGOPS_API_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json"
}

if REGOPS_API_URL is None or REGOPS_API_URL == "":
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
    try:
        commit_found = False  # Flag per sapere se almeno un file è stato trovato
        missing_files = []  # Lista dei file mancanti per il commit
        files_found = []  # Lista dei file validi che sono stati processati

        for file in commit.stats.files.keys():
            try:
                # Prova ad aprire e leggere il file
                with open(file, 'r', encoding='utf-8', errors='ignore') as f:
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
                    files_found.append(file)  # Aggiungi il file ai file trovati
                commit_found = True  # Se almeno un file è stato trovato, metti il flag su True

            except FileNotFoundError:
                # Aggiungi il file alla lista dei mancanti
                missing_files.append(file)

        # Se nessun file è stato elaborato o tutti i file sono mancanti, continua comunque
        if not commit_found:
            if missing_files:
                print(f"Commit {commit.hexsha} non contiene file validi. File mancanti: {', '.join(missing_files)}.")
            else:
                print(f"Commit {commit.hexsha} non contiene file da analizzare.")
        else:
            # Se ci sono file validi, elenca quali sono stati elaborati
            print(f"Commit {commit.hexsha} contiene i seguenti file analizzati: {', '.join(files_found)}")

    except GitCommandError as e:
        print(f"Errore nel commit {commit.hexsha}: {e}. Commit ignorato.")
        continue  # Ignora il commit e passa al successivo
    
# Prepara i dati da inviare a Laravel
data_to_send = {
    "pull_request": pull_request_data,
    "tags": tags_data
}

# Invio dei dati a Laravel
response = requests.post(REGOPS_API_URL, json=data_to_send, headers=headers)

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
    raise SystemExit(f"Errore HTTP {response.status_code} dall'API RegOps.")
