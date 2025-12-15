# Déployer l'application sur le cloud (IaaS)

## Prérequis:
- Docker
- Docker compose
- Accès Internet

1. Placer les fichiers du présent dossier sur le serveur cible.

2. Renommer le fichier .env.example en .env et modifier les variables APP_DATABASE_USER et APP_DATABASE_PASSWORD.

3. Exécuter la commande suivante:

```
docker compose up --build
```

En cas de problèmes il se peut qu'il faille ajuster les permissions de l'utilisateur, qui doit pouvoir utiliser Docker.

----------

## Installation de Docker

1. Exécuter les commandes suivantes:

```
sudo apt update
```

```
sudo apt install ca-certificates curl gnupg lsb-release
```

```
sudo mkdir -p /etc/apt/keyrings
```

```
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
```

```
sudo chmod a+r /etc/apt/keyrings/docker.gpg
```

```
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
``` 

```
sudo apt update
``` 

``` 
sudo apt install docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
``` 

2. Pour démarrer le service Docker, exécutez la commande suivante:

```
sudo systemctl start docker && sudo systemctl enable docker
``` 

3. Ajouter l'utilisateur au groupe docker requis:

``` 
sudo usermod -aG docker $USER
```

4. Tester avec n'importe quelle commande docker:

```
docker --version
```

```
docker compose version
```
