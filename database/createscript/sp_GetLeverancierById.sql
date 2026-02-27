USE jamin;

DROP PROCEDURE IF EXISTS sp_GetLeverancierById;
DELIMITER $$
CREATE PROCEDURE sp_GetLeverancierById(IN p_id INT)
BEGIN
    SELECT l.*, c.Straat, c.Huisnummer, c.Postcode, c.Stad
    FROM Leverancier l
    LEFT JOIN Contact c ON c.Id = l.ContactId
    WHERE l.Id = p_id;
END$$
DELIMITER ;
