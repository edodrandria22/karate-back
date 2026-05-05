create view v_ceintures_etudiants as
    select 
        ce.id,
        ce.etudiant_id,
        ce.ceinture_id,
        ce.date_ceinture,
        c.name,
        ce.created_at,
        ce.deleted_at
        from ceintures_etudiants ce
        join ceintures c on ce.ceinture_id = c.id;