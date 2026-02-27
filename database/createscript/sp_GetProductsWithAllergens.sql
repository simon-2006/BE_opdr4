USE jamin;

-- Verwijder de procedure als deze al bestaat
DROP PROCEDURE IF EXISTS sp_GetProductsWithAllergens;

-- Zet een andere delimiter zodat de hele procedure goed wordt ingelezen
DELIMITER $$

CREATE PROCEDURE sp_GetProductsWithAllergens(
    IN allergeenId INT
)
BEGIN
    SELECT 
        p.Id AS ProductId,
        p.Naam AS ProductNaam,
        a.Id AS AllergeenId,
        a.Naam AS AllergeenNaam,
        a.Omschrijving,
        m.AantalAanwezig
    FROM Product p
    INNER JOIN ProductPerAllergeen pa ON p.Id = pa.ProductId
    INNER JOIN Allergeen a ON pa.AllergeenId = a.Id
    LEFT JOIN Magazijn m ON p.Id = m.ProductId
    WHERE 
        p.IsActief = 1
        AND pa.IsActief = 1
        AND a.IsActief = 1
        AND (allergeenId IS NULL OR pa.AllergeenId = allergeenId)
    ORDER BY p.Naam ASC, a.Naam ASC;
END $$

-- Zet de delimiter terug naar standaard ;
DELIMITER ;
