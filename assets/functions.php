<?php
require_once 'db.php';

function login($username, $password) {
    global $ordbank;

    $sql = "SELECT * FROM anvandare WHERE anvandarnamn = :username";
    $stmt = $ordbank->prepare($sql);
    $stmt->bindValue(':username', $username);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['losenord'])) {
        return true;
    } else {
        return false;
    }
}

function getUser($username){
    global $ordbank;

    $sql = "SELECT * FROM anvandare WHERE anvandarnamn = :username";

    $stmt = $ordbank->prepare($sql);

    $stmt->bindValue(':username', $username);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function addUser($felt){
    global $ordbank;

    $sql = "INSERT INTO anvandare(anvandarnamn, email, losenord)
            VALUES (:username, :email, :password)";

    $stmt = $ordbank->prepare($sql);

    $stmt->bindValue(':username', $felt['username']);
    $stmt->bindValue(':email', $felt['email']);
    $stmt->bindValue(':password', $felt['password']);

    try {
        return $stmt->execute();
    }
    catch(Exception $e) {
        return false;
    }
}

function searchWord($search){
    global $ordbank;

    $sql = "SELECT ord, ord_id FROM ord WHERE ord = :search";

    $stmt = $ordbank->prepare($sql);

    $stmt->bindValue(':search', $search,PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getWordInfo($wordId){
    global $ordbank;

    $sql = "SELECT
    ord.ord_id,
    ord.ord,
    ord.ord_typ,
    definition.def_id,
    definition.definition,

    (
        SELECT GROUP_CONCAT(
            DISTINCT ex_mening.mening
            SEPARATOR '|'
        )
        FROM ex_mening
        WHERE ex_mening.def_id = definition.def_id
    ) AS exempelmeningar,

    (
        SELECT GROUP_CONCAT(
            DISTINCT relaterat_ord.ord
            ORDER BY relaterat_ord.ord
            SEPARATOR '|'
        )
        FROM ord_relation
       JOIN ord AS relaterat_ord
            ON ord_relation.relaterat_ord_id = relaterat_ord.ord_id
        WHERE ord_relation.ord_id = ord.ord_id
    ) AS ordrelation,

    (
        SELECT GROUP_CONCAT(
            ord_relation.relations_typ
            ORDER BY ord_relation.relaterat_ord_id
            SEPARATOR '|'
        )
        FROM ord_relation
        WHERE ord_relation.ord_id = ord.ord_id
    ) AS relationstyp

FROM ord

LEFT JOIN definition
    ON ord.ord_id = definition.ord_id

WHERE ord.ord_id = :wordId";

    $stmt = $ordbank->prepare($sql);

    $stmt->bindValue(':wordId', $wordId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Sökning på endast ordet prov
// SELECT * FROM `ord` INNER JOIN definition ON ord.ord_id = definition.ord_id WHERE ord = 'prov';
//$sql = "SELECT * FROM ord INNER JOIN definition ON ord.ord_id = definition.ord_id WHERE ord = :word";

// Sökning på definitioner som innehåller ordet "eller"
// SELECT * FROM `ord` INNER JOIN definition ON ord.ord_id = definition.ord_id WHERE definition.definition LIKE '%eller%';

function liveSearch($search) {
    global $ordbank;

    $sql = "SELECT ord_id, ord FROM ord WHERE ord LIKE :search ORDER BY ord ASC LIMIT 10";

    $stmt = $ordbank->prepare($sql);

    $stmt->bindValue(':search', $search . '%', PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function searchHistory($userId, $wordId){
    global $ordbank;

    $sql = "INSERT INTO sok_historik(anv_id, ord_id) VALUES(:userId, :wordId)";

    $stmt = $ordbank->prepare($sql);

    $stmt->bindValue(':userId', $userId, PDO::PARAM_INT);
    $stmt->bindValue(':wordId', $wordId, PDO::PARAM_INT);

     try {
        return $stmt->execute();
    }
    catch (Exception $e) {
        return false;
    }
}

function getHistory($userId){
    global $ordbank;

    $sql = "SELECT ord.ord_id, ord.ord, sok_historik.sok_datum FROM sok_historik JOIN ord ON sok_historik.ord_id = ord.ord_id WHERE sok_historik.anv_id = :userId
    ORDER BY sok_historik.sok_datum DESC LIMIT 10";

    $stmt = $ordbank->prepare($sql);

    $stmt ->bindValue(':userId', $userId);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
