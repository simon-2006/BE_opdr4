-- Stored procedures for Jamin project

-- New procedures for user story

use jamin;

DELIMITER //

DROP PROCEDURE IF EXISTS sp_GetProductsWithAllergens //

CREATE PROCEDURE sp_GetProductsWithAllergens(IN allergeenId INT)
BEGIN
    SELECT p.Id as ProductId, p.Naam as ProductNaam, a.Id as AllergeenId, a.Naam as AllergeenNaam, a.Omschrijving, m.AantalAanwezig
    FROM Product p
    INNER JOIN ProductPerAllergeen pa ON p.Id = pa.ProductId
    INNER JOIN Allergeen a ON pa.AllergeenId = a.Id
    LEFT JOIN Magazijn m ON p.Id = m.ProductId
    WHERE p.IsActief = 1 AND pa.IsActief = 1 AND a.IsActief = 1 AND (allergeenId IS NULL OR pa.AllergeenId = allergeenId)
    ORDER BY p.Naam ASC, a.Naam ASC;
END //

DELIMITER ;

DELIMITER //

DROP PROCEDURE IF EXISTS sp_GetLeverancierInfo //

CREATE PROCEDURE sp_GetLeverancierInfo(IN productId INT)
BEGIN
    SELECT l.Id, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel,
           c.Straat, c.Huisnummer, c.Postcode, c.Stad
    FROM Leverancier l
    LEFT JOIN Contact c ON l.ContactId = c.Id
    INNER JOIN ProductPerLeverancier pl ON l.Id = pl.LeverancierId
    WHERE pl.ProductId = productId AND l.IsActief = 1 AND pl.IsActief = 1
    LIMIT 1;
END //

DELIMITER ;
