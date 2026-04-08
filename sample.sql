ALTER TABLE medical_files
	ADD COLUMN exam_type VARCHAR (50) DEFAULT NULL AFTER file_data,
    ADD COLUMN exam_date DATE DEFAULT NULL AFTER exam_type;