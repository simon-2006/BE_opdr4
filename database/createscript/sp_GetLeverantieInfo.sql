USE jamin;

DROP PROCEDURE IF EXISTS sp_GetLeverancierInfo;

DELIMITER $$

CREATE PROCEDURE sp_GetLeverancierInfo(
    IN p_LeverancierId INT
)
BEGIN
    SELECT DISTINCT
          LEV.Naam
        , LEV.ContactPersoon
        , LEV.LeverancierNummer
        , LEV.Mobiel
    FROM Leverancier AS LEV
    INNER JOIN ProductPerLeverancier AS PPLE
        ON LEV.Id = PPLE.LeverancierId
    WHERE PPLE.LeverancierId = p_LeverancierId;
END$$

DELIMITER ;
