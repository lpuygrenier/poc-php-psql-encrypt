package com.example.pocpsql;

import org.hibernate.Session;
import org.hibernate.SessionFactory;
import org.hibernate.cfg.Configuration;

import java.util.List;
import java.util.Map;

public class Main {
    public static void main(String[] args) {
        SessionFactory sessionFactory = new Configuration().configure().buildSessionFactory();

        try (Session session = sessionFactory.openSession()) {

            // Query 3: Hibernate query
            long start3 = System.nanoTime();
            List<PocJava> pocs = session.createQuery("FROM PocJava ORDER BY encryptedValue DESC", PocJava.class).getResultList();
            long end3 = System.nanoTime();
            System.out.println("Query 3 time: " + (end3 - start3) / 1_000_000.0 + " ms");

            var poc = pocs.getFirst();
            if (poc != null) {
                System.out.println("ID: " + poc.getId());
                System.out.println("Value: " + poc.getValue());
                System.out.println("Decrypted Value: " + poc.getEncryptedValue()); // Now decrypted automatically
            }


            // Query 1: Raw select
            long start1 = System.nanoTime();
            List<Object[]> results1 = session.createNativeQuery("SELECT id, value, encrypted_value FROM poc ORDER BY encrypted_value DESC", Object[].class).getResultList();
            long end1 = System.nanoTime();
            System.out.println("Query 1 time: " + (end1 - start1) / 1_000_000.0 + " ms");
            if (!results1.isEmpty()) {
                Object[] row = results1.get(0);
                System.out.println("ID: " + row[0]);
                System.out.println("Value: " + row[1]);
                System.out.println("Encrypted Value: " + bytesToHex((byte[]) row[2]));
            }

            // Query 2: Raw select with decrypt
            long start2 = System.nanoTime();
            List<Object[]> results2 = session.createNativeQuery("SELECT id, value, pgp_sym_decrypt(encrypted_value, 'secret_key') FROM poc ORDER BY encrypted_value DESC LIMIT 1", Object[].class).getResultList();
            long end2 = System.nanoTime();
            System.out.println("Query 2 time: " + (end2 - start2) / 1_000_000.0 + " ms");
            if (!results2.isEmpty()) {
                Object[] row = results2.get(0);
                System.out.println("ID: " + row[0]);
                System.out.println("Value: " + row[1]);
                System.out.println("Decrypted Value: " + row[2]);
            }


        } finally {
            sessionFactory.close();
        }
    }

    private static String bytesToHex(byte[] bytes) {
        StringBuilder sb = new StringBuilder();
        for (byte b : bytes) {
            sb.append(String.format("%02x", b));
        }
        return sb.toString();
    }
}