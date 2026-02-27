USE jamin;

DROP PROCEDURE IF EXISTS sp_GetLeverancierInfo;

DELIMITER $$

CREATE PROCEDURE sp_GetLeverancierInfo(
    IN p_ProductId INT
)
BEGIN
    SELECT DISTINCT
          LEV.Naam,
          LEV.ContactPersoon,
          LEV.LeverancierNummer,
          LEV.Mobiel,
          CT.Straat,
          CT.Huisnummer,
          CT.Postcode,
          CT.Stad
    FROM Leverancier AS LEV
    INNER JOIN ProductPerLeverancier AS PPL
        ON LEV.Id = PPL.LeverancierId
    LEFT JOIN Contact AS CT
        ON LEV.ContactId = CT.Id
    WHERE PPL.ProductId = p_ProductId;
END$$

DELIMITER ;