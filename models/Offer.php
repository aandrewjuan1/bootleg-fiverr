<?php

require_once 'config/Database.php';

class Offer {
    private $conn;
    private $table_name = "offers";

    public $id;
    public $client_id;
    public $proposal_id;
    public $message;
    public $budget;
    public $delivery_time;
    public $status;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        // Check if client already submitted an offer to this proposal
        if($this->hasExistingOffer()) {
            return false; // Return false to indicate duplicate submission
        }

        $query = "INSERT INTO " . $this->table_name . "
                  SET client_id=:client_id, proposal_id=:proposal_id, message=:message,
                      budget=:budget, delivery_time=:delivery_time, status=:status";

        $stmt = $this->conn->prepare($query);

        $this->client_id = htmlspecialchars(strip_tags($this->client_id));
        $this->proposal_id = htmlspecialchars(strip_tags($this->proposal_id));
        $this->message = htmlspecialchars(strip_tags($this->message));
        $this->budget = htmlspecialchars(strip_tags($this->budget));
        $this->delivery_time = htmlspecialchars(strip_tags($this->delivery_time));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":client_id", $this->client_id);
        $stmt->bindParam(":proposal_id", $this->proposal_id);
        $stmt->bindParam(":message", $this->message);
        $stmt->bindParam(":budget", $this->budget);
        $stmt->bindParam(":delivery_time", $this->delivery_time);
        $stmt->bindParam(":status", $this->status);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function hasExistingOffer() {
        $query = "SELECT id FROM " . $this->table_name . "
                  WHERE client_id = :client_id AND proposal_id = :proposal_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":client_id", $this->client_id);
        $stmt->bindParam(":proposal_id", $this->proposal_id);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function getByClientId($client_id) {
        $query = "SELECT o.*, p.title as proposal_title, u.first_name, u.last_name, u.username
                  FROM " . $this->table_name . " o
                  LEFT JOIN proposals p ON o.proposal_id = p.id
                  LEFT JOIN users u ON p.freelancer_id = u.id
                  WHERE o.client_id = :client_id
                  ORDER BY o.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":client_id", $client_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByProposalId($proposal_id) {
        $query = "SELECT o.*, u.first_name, u.last_name, u.username
                  FROM " . $this->table_name . " o
                  LEFT JOIN users u ON o.client_id = u.id
                  WHERE o.proposal_id = :proposal_id
                  ORDER BY o.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":proposal_id", $proposal_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT o.*, p.title as proposal_title, u.first_name, u.last_name, u.username
                  FROM " . $this->table_name . " o
                  LEFT JOIN proposals p ON o.proposal_id = p.id
                  LEFT JOIN users u ON o.client_id = u.id
                  WHERE o.id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->client_id = $row['client_id'];
            $this->proposal_id = $row['proposal_id'];
            $this->message = $row['message'];
            $this->budget = $row['budget'];
            $this->delivery_time = $row['delivery_time'];
            $this->status = $row['status'];
            $this->created_at = $row['created_at'];
            return $row;
        }
        return false;
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . "
                  SET status = :status
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }
}
