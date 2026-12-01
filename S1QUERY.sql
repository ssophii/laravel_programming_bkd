select * from User where role='operator';

select count(A.status) from Absensi A where A.status='H' and A.user_id = User.id;

select * from User where status="h" is null