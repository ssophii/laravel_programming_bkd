select sum(case when status='H' then 1 else 0 end) as hadir, 
    sum(case when status='I' then 1 else 0 end) as izin, 
    sum(case when status='TK' then 1 else 0 end) as tidak_hadir 
    from Absensi;