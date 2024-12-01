# SAÉ 3.01 - Développement d’une application

## Auteurs

- **COLLOT Benoit**     (coll0261)
- **DURUSSEL Valentin** (duru0013)
- **LABESTE Raphaël**   (labe0015)
- **PHAM Hoang Long**   (pham0019)
- **VIDAL Martin**      (vida0018)

## Requirements

- **PHP** >= 8.1
- **Composer** >= 2.8
- **Node.js**
- **npm**

## Installation / Configuration

To install this project, simply clone the git repository on your machine.

```bash
git clone https://iut-info.univ-reims.fr/gitlab/vida0018/sae3-01.git
```

### **Node.js** and **npm** configuration

#### Step 1

Open a terminal and run the following commands:

```bash
node -v
npm -v
```

If version numbers appear (e.g. v16.13.0 for Node.js and 8.1.0 for npm), you have already installed them. You can proceed directly to [Install Composer](#Install-Composer).

Otherwise, continue with the installation.

#### Step 2: Download and install Node.js

- Go to the official Node.js website: [nodejs.org](https://nodejs.org/).

- Download the LTS version (recommended for most users).

![nodejs website](screenshots/node-webpage.png)

1) Install Node.js

    - **Windows**: Follow the installation wizard.
    - **Mac OS**: Drag and drop the Node.js installer into the ``Applications`` folder.
    - **Linux**: Follow the instructions specific to your distribution, available on the site.

2) During installation

    - Make sure the **npm package manager** option is selected.
    - Under Windows, accept the addition of Node.js to the **PATH**.

#### Step 3: Check installation

After installation, reopen your terminal and check the installed versions:

```bash
node -v
npm -v
```

### Install Composer

Run the following commande :

```bash
composer install
```

### Configuring DataBase access

1) Copy the ``.env`` file to ``.env.local`` at the root of your project.

2) Modify the following line to adapt it to your phpmyadmin logins/mdp

![DB configuration](screenshots/db-conf.png)

>  💡 If you don't have a DB, it will be created with “yourBDName” in all cases.



## Base de Donnée

![](Database.png)

Les champs prenant une heure pour obtenir les minute faire sur le chiffre après la virgules :` /100*60 `:

* time dans Path
* visitTime dans Place
* openning dans TimeTable
* closing dans TimeTable

## Testing the application

In the development context, here are some users you can use to log to the app, all of them having the password **test** :

- Admin : **admin@example.com**, **root@example.com**
- User : **alain.proviste@example.com**