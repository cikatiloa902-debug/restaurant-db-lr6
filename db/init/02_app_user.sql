GRANT SELECT (id, login, password_hash, role, email, secret_note, balance),
      UPDATE (balance) ON secdemo.users TO 'app_sec'@'%';
GRANT SELECT (id, full_name, group_name, email) ON secdemo.students TO 'app_sec'@'%';
GRANT SELECT (id, author, body, created_at), INSERT (author, body)
      ON secdemo.messages TO 'app_sec'@'%';
