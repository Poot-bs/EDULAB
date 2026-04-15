USE biblio;
DELIMITER //
DROP TRIGGER IF EXISTS before_emprunter_insert //
CREATE TRIGGER before_emprunter_insert 
BEFORE INSERT ON emprunter 
FOR EACH ROW 
BEGIN
    DECLARE stock INT;
    SELECT Quantite INTO stock FROM livre WHERE CodeLivre = NEW.CodeLivre;
    IF stock <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Rupture de stock pour ce livre';
    END IF;
END //
DELIMITER ;
