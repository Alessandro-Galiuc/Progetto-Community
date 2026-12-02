<?php

// definisce la classe Post che rappresenta un singolo post della community (pattern Active Record / Model)
class Post{

    public ?int $idp;
    public string $titolo;
    public string $descrizione;
    public string $data;
    public string $ora;
    public string $img;
    public int $idu;
    public int $idcat;

    // costruttore: inizializza le proprietà dell'oggetto quando viene creata una nuova istanza di Post
    public function __construct(
        int $idp = null,
        string $titolo = "",
        string $descrizione = "",
        string $data = "",
        string $ora = "",
        string $img = "",
        int $idu = null,
        int $idcat = null

    ){
        $this->idp = $idp;
        $this->titolo = $titolo;
        $this->descrizione = $descrizione;
        $this->data = $data;
        $this->ora = $ora;
        $this->img = $img;
        $this->idu = $idu;
        $this->idcat = $idcat;
    }

    // tutti i metodi necessario
    // salva il post sul database: inserisce un nuovo record se $idp è null, oppure aggiorna quello esistente
    public function salva(PDO $pdo): bool{
        // controlla identità stretta con null: se non ha ancora un ID, va inserito come nuovo post
        if($this->idp === null){
            $stmt = $pdo->prepare("INSERT INTO post (titolo, descrizione, data, ora, img, idu, idcat) VALUES (?, ?, ?, ?, ?, ?, ?)");
            // esegue la query sostituendo i ? con i valori delle proprietà dell'oggetto
            $ok = $stmt->execute([
                $this->titolo,
                $this->descrizione,
                $this->data,
                $this->ora,
                $this->img,
                $this->idu,
                $this->idcat
            ]);
            // se l'inserimento è andato a buon fine, recupera l'ID generato dal DB e lo assegna a $this->idp
            if($ok){
                $this->idp = (int)$pdo->lastInsertId();
            }

            return $ok;

        }
        // se $this->idp non è null, il post esiste già: prepara la query di aggiornamento
        $stmt = $pdo->prepare("UPDATE post SET titolo = ?, descrizione = ?, img = ?, idcat = ? WHERE idp = ?");
        // ssegue l'UPDATE aggiornando i campi modificabili solo per il record con quell'idp
        return $stmt->execute([
            $this->titolo,
            $this->descrizione,
            $this->img,
            $this->idcat,
            $this->idp
        ]);

    }
    // Metodo statico: elimina dal database il post corrispondente all'ID passato
    public static function eliminaPerId(PDO $pdo, int $idp):bool {
        // Prepara la query DELETE filtrando tramite WHERE su idp
        $stmt = $pdo->prepare("DELETE FROM post WHERE idp = ?");
        return $stmt->execute([$idp]);
    }

    // Metodo statico: recupera tutti i record dalla tabella post sotto forma di array
    public static function prendiTutti(PDO $pdo): array{
        $sql = "SELECT p.idu, p.idp, p.img, p.titolo, p.descrizione, 
        p.data, p.ora, cat.nome categ, u.nome nomeu, u.cognome cognomeu 
        FROM post p INNER JOIN categorie cat ON p.idcat = cat.idcat 
        INNER JOIN utenti u ON p.idu = u.idu 
        ORDER BY p.idp DESC, p.data DESC, p.ora DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    public static function prendiCategorie(PDO $pdo): array{
        $sql = "SELECT * FROM categorie";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    public static function prendiPostPerId(PDO $pdo, $idp): array{
        $sql = "SELECT * FROM post WHERE idp = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idp]);
        $riga = $stmt->fetch();
        return $riga;
    }

    // static prendiTutti
    // static prendoPerId
    // ...


}

?>