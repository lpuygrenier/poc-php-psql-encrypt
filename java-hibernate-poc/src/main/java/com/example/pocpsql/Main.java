package com.example.pocpsql;

import org.hibernate.Session;
import org.hibernate.SessionFactory;
import org.hibernate.cfg.Configuration;

import java.util.Comparator;
import java.util.List;

public class Main {
    public static void main(String[] args) {
        SessionFactory sessionFactory = new Configuration().configure().buildSessionFactory();

        try (Session session = sessionFactory.openSession()) {

            // insert200kPocJava(sessionFactory);

            // performHibernateQuery(session);
            // performRawQuery(session);
            performRawDecryptQuery(session);

        } finally {
            sessionFactory.close();
        }
    }

    private static void performHibernateQuery(Session session) {
        // Query 3: Hibernate query
        long start3 = System.nanoTime();
        List<PocJava> pocs = session.createQuery("FROM PocJava", PocJava.class).getResultList();
        pocs.sort(Comparator.comparing(PocJava::getEncryptedValue).reversed());
        long end3 = System.nanoTime();
        System.out.println("Query 3 time: " + (end3 - start3) / 1_000_000.0 + " ms");

        var poc = pocs.getFirst();
        if (poc != null) {
            System.out.println("ID: " + poc.getId());
            System.out.println("Value: " + poc.getValue());
            System.out.println("Decrypted Value: " + poc.getEncryptedValue()); // Now decrypted automatically
        }
    }

    private static void performRawQuery(Session session) {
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
    }

    private static void performRawDecryptQuery(Session session) {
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
    }

    private static String bytesToHex(byte[] bytes) {
        StringBuilder sb = new StringBuilder();
        for (byte b : bytes) {
            sb.append(String.format("%02x", b));
        }
        return sb.toString();
    }

    private static String generateValue(int i) {
        char c1 = (char) ('a' + (i / (26 * 26 * 26)) % 26);
        char c2 = (char) ('a' + (i / (26 * 26)) % 26);
        char c3 = (char) ('a' + (i / 26) % 26);
        char c4 = (char) ('a' + i % 26);
        return "" + c1 + c2 + c3 + c4;
    }

    public static void insert200kPocJava(SessionFactory sessionFactory) {
        long start = System.nanoTime();
        try (Session session = sessionFactory.openSession()) {
            session.beginTransaction();
            for (int i = 0; i < 200000; i++) {
                PocJava poc = new PocJava();
                String value = generateValue(i);
                poc.setValue(value);
                poc.setEncryptedValue(value);
                session.save(poc);
                if (i % 1000 == 0) {
                    session.flush();
                    session.clear();
                }
            }
            session.getTransaction().commit();
        }
        long end = System.nanoTime();
        System.out.println("Insert time: " + (end - start) / 1_000_000.0 + " ms");
    }
}