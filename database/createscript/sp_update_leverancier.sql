USE jamin;

DROP PROCEDURE IF EXISTS sp_update_leverancier;

DELIMITER $$



CREATE PROCEDURE sp_update_leverancier(
    IN p_Id INT,
    IN p_Naam VARCHAR(100),
    IN p_ContactPersoon VARCHAR(100),
    IN p_LeverancierNummer VARCHAR(20),
    IN p_Mobiel VARCHAR(20),
    IN p_Straat VARCHAR(100),
    IN p_Huisnummer VARCHAR(10),
    IN p_Postcode VARCHAR(10),
    IN p_Stad VARCHAR(100)
)
BEGIN
    UPDATE Leverancier
    SET
        Naam = p_Naam,
        ContactPersoon = p_ContactPersoon,
        LeverancierNummer = p_LeverancierNummer,
        Mobiel = p_Mobiel
    WHERE Id = p_Id;

    UPDATE Contact
    SET
        Straat = p_Straat,
        Huisnummer = p_Huisnummer,
        Postcode = p_Postcode,
        Stad = p_Stad
    WHERE Id = (SELECT ContactId FROM Leverancier WHERE Id = p_Id);
END$$

DELIMITER ;
