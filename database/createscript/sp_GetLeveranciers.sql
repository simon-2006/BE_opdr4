USE jamin;

DROP PROCEDURE IF EXISTS sp_GetLeveranciers;
DELIMITER $$
CREATE PROCEDURE sp_GetLeveranciers(IN p_limit INT, IN p_offset INT)
BEGIN
    SELECT Id, Naam, ContactPersoon, LeverancierNummer, Mobiel
    FROM Leverancier
    ORDER BY Naam
    LIMIT p_limit OFFSET p_offset;
END$$
DELIMITER ;
