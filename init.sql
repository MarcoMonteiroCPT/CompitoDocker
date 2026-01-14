USE appdb;

CREATE TABLE IF NOT EXISTS utenti (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(50)
);

INSERT INTO utenti(nome) VALUES ('Marco'), ('Erisa'), ('Leo');
