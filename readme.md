this serve as a example crud 
and example of stored procedure 

install also postman 


CREATE PROCEDURE sp_InsertEmployee
    @FirstName NVARCHAR(50),
    @LastName NVARCHAR(50),
    @Email NVARCHAR(100),
    @Phone NVARCHAR(20),
    @DepartmentID INT,
    @Salary DECIMAL(10,2)
AS
BEGIN
    SET NOCOUNT ON;
    
    BEGIN TRY
        -- Check if email already exists
        IF EXISTS (SELECT 1 FROM Employees WHERE Email = @Email)
        BEGIN
            RAISERROR('Email already exists!', 16, 1);
            RETURN;
        END
        
        -- Insert new employee
        INSERT INTO Employees (FirstName, LastName, Email, Phone, DepartmentID, Salary, CreatedDate)
        VALUES (@FirstName, @LastName, @Email, @Phone, @DepartmentID, @Salary, GETDATE());
        
        -- Return the newly created ID
        SELECT SCOPE_IDENTITY() AS NewEmployeeID;
        
        PRINT 'Employee inserted successfully!';
    END TRY
    BEGIN CATCH
        PRINT ERROR_MESSAGE();
        THROW;
    END CATCH
END;
2. UPDATE Stored Procedure
sql
CREATE PROCEDURE sp_UpdateEmployee
    @EmployeeID INT,
    @FirstName NVARCHAR(50),
    @LastName NVARCHAR(50),
    @Email NVARCHAR(100),
    @Phone NVARCHAR(20),
    @DepartmentID INT,
    @Salary DECIMAL(10,2)
AS
BEGIN
    SET NOCOUNT ON;
    
    BEGIN TRY
        -- Check if employee exists
        IF NOT EXISTS (SELECT 1 FROM Employees WHERE EmployeeID = @EmployeeID)
        BEGIN
            RAISERROR('Employee not found!', 16, 1);
            RETURN;
        END
        
        -- Check if email already exists for another employee
        IF EXISTS (SELECT 1 FROM Employees WHERE Email = @Email AND EmployeeID != @EmployeeID)
        BEGIN
            RAISERROR('Email already exists for another employee!', 16, 1);
            RETURN;
        END
        
        -- Update employee
        UPDATE Employees
        SET FirstName = @FirstName,
            LastName = @LastName,
            Email = @Email,
            Phone = @Phone,
            DepartmentID = @DepartmentID,
            Salary = @Salary,
            ModifiedDate = GETDATE()
        WHERE EmployeeID = @EmployeeID;
        
        -- Return updated record
        SELECT * FROM Employees WHERE EmployeeID = @EmployeeID;
        
        PRINT 'Employee updated successfully!';
    END TRY
    BEGIN CATCH
        PRINT ERROR_MESSAGE();
        THROW;
    END CATCH
END;
3. DELETE Stored Procedure
sql
CREATE PROCEDURE sp_DeleteEmployee
    @EmployeeID INT,
    @SoftDelete BIT = 1  -- 1 for soft delete, 0 for hard delete
AS
BEGIN
    SET NOCOUNT ON;
    
    BEGIN TRY
        -- Check if employee exists
        IF NOT EXISTS (SELECT 1 FROM Employees WHERE EmployeeID = @EmployeeID)
        BEGIN
            RAISERROR('Employee not found!', 16, 1);
            RETURN;
        END
        
        IF @SoftDelete = 1
        BEGIN
            -- Soft delete - just mark as deleted
            UPDATE Employees
            SET IsDeleted = 1,
                DeletedDate = GETDATE()
            WHERE EmployeeID = @EmployeeID;
            
            PRINT 'Employee soft deleted successfully!';
        END
        ELSE
        BEGIN
            -- Hard delete - check for foreign key constraints
            IF EXISTS (SELECT 1 FROM Orders WHERE EmployeeID = @EmployeeID)
            BEGIN
                RAISERROR('Cannot delete employee with existing orders!', 16, 1);
                RETURN;
            END
            
            -- Hard delete
            DELETE FROM Employees
            WHERE EmployeeID = @EmployeeID;
            
            PRINT 'Employee permanently deleted successfully!';
        END
    END TRY
    BEGIN CATCH
        PRINT ERROR_MESSAGE();
        THROW;
    END CATCH
END;
4. Combined CRUD Stored Procedure (All-in-one)
sql
CREATE PROCEDURE sp_ManageEmployee
    @OperationType CHAR(1),  -- 'I'=Insert, 'U'=Update, 'D'=Delete
    @EmployeeID INT = NULL,
    @FirstName NVARCHAR(50) = NULL,
    @LastName NVARCHAR(50) = NULL,
    @Email NVARCHAR(100) = NULL,
    @Phone NVARCHAR(20) = NULL,
    @DepartmentID INT = NULL,
    @Salary DECIMAL(10,2) = NULL
AS
BEGIN
    SET NOCOUNT ON;
    
    BEGIN TRY
        IF @OperationType = 'I'  -- INSERT
        BEGIN
            IF @FirstName IS NULL OR @LastName IS NULL OR @Email IS NULL
            BEGIN
                RAISERROR('FirstName, LastName, and Email are required for insert', 16, 1);
                RETURN;
            END
            
            INSERT INTO Employees (FirstName, LastName, Email, Phone, DepartmentID, Salary, CreatedDate)
            VALUES (@FirstName, @LastName, @Email, @Phone, @DepartmentID, @Salary, GETDATE());
            
            SELECT SCOPE_IDENTITY() AS NewEmployeeID;
            PRINT 'Employee inserted successfully!';
        END
        
        ELSE IF @OperationType = 'U'  -- UPDATE
        BEGIN
            IF @EmployeeID IS NULL
            BEGIN
                RAISERROR('EmployeeID is required for update', 16, 1);
                RETURN;
            END
            
            UPDATE Employees
            SET FirstName = ISNULL(@FirstName, FirstName),
                LastName = ISNULL(@LastName, LastName),
                Email = ISNULL(@Email, Email),
                Phone = ISNULL(@Phone, Phone),
                DepartmentID = ISNULL(@DepartmentID, DepartmentID),
                Salary = ISNULL(@Salary, Salary),
                ModifiedDate = GETDATE()
            WHERE EmployeeID = @EmployeeID;
            
            PRINT 'Employee updated successfully!';
        END
        
        ELSE IF @OperationType = 'D'  -- DELETE
        BEGIN
            IF @EmployeeID IS NULL
            BEGIN
                RAISERROR('EmployeeID is required for delete', 16, 1);
                RETURN;
            END
            
            DELETE FROM Employees WHERE EmployeeID = @EmployeeID;
            PRINT 'Employee deleted successfully!';
        END
        
        ELSE
        BEGIN
            RAISERROR('Invalid operation type. Use I, U, or D', 16, 1);
        END
    END TRY
    BEGIN CATCH
        PRINT ERROR_MESSAGE();
        THROW;
    END CATCH
END;
Sample Table Structure
sql
CREATE TABLE Employees (
    EmployeeID INT PRIMARY KEY IDENTITY(1,1),
    FirstName NVARCHAR(50) NOT NULL,
    LastName NVARCHAR(50) NOT NULL,
    Email NVARCHAR(100) UNIQUE NOT NULL,
    Phone NVARCHAR(20),
    DepartmentID INT,
    Salary DECIMAL(10,2),
    IsDeleted BIT DEFAULT 0,
    CreatedDate DATETIME DEFAULT GETDATE(),
    ModifiedDate DATETIME NULL,
    DeletedDate DATETIME NULL
);
Usage Examples
sql
-- Insert
EXEC sp_InsertEmployee 'John', 'Doe', 'john@example.com', '1234567890', 1, 50000;

-- Update
EXEC sp_UpdateEmployee 1, 'John', 'Smith', 'john.smith@example.com', '0987654321', 2, 55000;

-- Delete (soft)
EXEC sp_DeleteEmployee 1, 1;

-- Combined procedure
EXEC sp_ManageEmployee 'I', NULL, 'Jane', 'Smith', 'jane@example.com', '5551234', 1, 60000;
EXEC sp_ManageEmployee 'U', 1, NULL, NULL, 'jane.new@example.com', NULL, NULL, NULL;
EXEC sp_ManageEmployee 'D', 1;
These stored procedures include error handling, validation, and different delete options for robust database operations.

